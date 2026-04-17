from fastapi import FastAPI, Header, HTTPException, Depends
from pydantic import BaseModel
import os
import requests
import json
from dotenv import load_dotenv

# تحميل متغيرات البيئة
load_dotenv()

app = FastAPI()

# قراءة المفاتيح
AI_SERVICE_KEY = os.getenv("AI_SERVICE_KEY", "super-secret-ai-key")
OPENROUTER_API_KEY = os.getenv("OPENROUTER_API_KEY")

OPENROUTER_URL = "https://openrouter.ai/api/v1/chat/completions"

# =======================
# Models
# =======================

 
 

class SingleQuestionRequest(BaseModel):
    question_text: str
    type: str   # mcq | text
    lang: str = "ar"

# =======================
# API KEY CHECK
# =======================

async def verify_key(x_api_key: str = Header(...)):
    if x_api_key != AI_SERVICE_KEY:
        raise HTTPException(status_code=401, detail="Invalid API key")

# =======================
# Health test
# =======================

@app.get("/health")
def health():
    return {"status": "ok"}


# =======================
# OpenRouter Call
# =======================

def call_openrouter(prompt: str, system_message: str):
    headers = {
        "Authorization": f"Bearer {OPENROUTER_API_KEY}",
        "Content-Type": "application/json"
    }

    data = {
        "model": "openai/gpt-3.5-turbo",
        "messages": [
            {"role": "system", "content": system_message},
            {"role": "user", "content": prompt}
        ]
    }

    response = requests.post(OPENROUTER_URL, json=data, headers=headers)

    if response.status_code != 200:
        raise HTTPException(
            status_code=response.status_code,
            detail=response.text
        )

    return response.json()["choices"][0]["message"]["content"].strip()

 
 
# =======================
# انشاء سؤال
# Generate Single Question (Laravel uses this)
# =======================

@app.post("/v1/generate-question", dependencies=[Depends(verify_key)])
def generate_single_question(req: SingleQuestionRequest):
    try:
        if req.type == "mcq":
            system_msg = "You generate multiple choice questions."
            prompt = f"""
Generate ONE multiple choice question in {req.lang}.
Return ONLY valid JSON:

{{
  "type": "mcq",
  "question": "question text",
  "choices": ["A", "B", "C", "D"],
  "correct_index": 0
}}

Topic:
{req.question_text}
"""
        else:
            system_msg = "You generate open-ended questions."
            prompt = f"""
Generate ONE open-ended question in {req.lang}.
Return ONLY valid JSON:

{{
  "type": "text",
  "question": "question text",
  "answer": "model answer"
}}

Topic:
{req.question_text}
"""

        ai_response = call_openrouter(prompt, system_msg)

        # تنظيف الرد (لو فيه ```json)
        ai_response = ai_response.replace("```json", "").replace("```", "").strip()

        return json.loads(ai_response)

    except Exception as e:
        raise HTTPException(status_code=500, detail=str(e))



# =======================
# التاكد من الجواب
# Compare Text Answers (Laravel uses this)
# =======================

class CompareTextRequest(BaseModel):
    student_answer: str
    model_answer: str
    lang: str = "ar"


def simple_text_comparison(student: str, model: str, lang: str = "ar"):
    student = student.strip()
    model = model.strip()

    if not student:
        return {
            "is_correct": False,
            "similarity_score": 0,
            "feedback": "الإجابة فارغة" if lang == "ar" else "Answer is empty"
        }

    if student.lower() == model.lower():
        return {
            "is_correct": True,
            "similarity_score": 100,
            "feedback": "إجابة صحيحة تماماً" if lang == "ar" else "Perfect answer"
        }

    words_student = set(student.lower().split())
    words_model = set(model.lower().split())

    if not words_model:
        similarity = 0
    else:
        similarity = int(len(words_student & words_model) / len(words_model) * 100)

    return {
        "is_correct": similarity >= 60,
        "similarity_score": similarity,
        "feedback": (
            f"إجابة جيدة ({similarity}%)"
            if similarity >= 60
            else f"الإجابة تحتاج إلى تحسين ({similarity}%)"
        )
    }


def call_openrouter_safe(prompt: str, system_message: str):
    if not OPENROUTER_API_KEY:
        return None

    headers = {
        "Authorization": f"Bearer {OPENROUTER_API_KEY}",
        "Content-Type": "application/json",
        "HTTP-Referer": "http://localhost:8000",
        "X-Title": "Quiz App"
    }

    payload = {
        "model": "openai/gpt-3.5-turbo",
        "temperature": 0.3,
        "max_tokens": 400,
        "messages": [
            {"role": "system", "content": system_message},
            {"role": "user", "content": prompt}
        ]
    }

    try:
        res = requests.post(
            OPENROUTER_URL,
            json=payload,
            headers=headers,
            timeout=30
        )
        res.raise_for_status()

        content = res.json()["choices"][0]["message"]["content"]
        content = content.replace("```json", "").replace("```", "").strip()

        return json.loads(content)

    except Exception:
        return None


@app.post("/v1/compare-text-answers", dependencies=[Depends(verify_key)])
def compare_text_answers(req: CompareTextRequest):

    # إجابة فاضية → رجّع فوراً
    if not req.student_answer or not req.student_answer.strip():
        return {
            "is_correct": False,
            "similarity_score": 0,
            "feedback": "الإجابة فارغة" if req.lang == "ar" else "Answer is empty"
        }

    prompt = f"""
Compare the following answers in {req.lang}.

Student Answer:
{req.student_answer}

Model Answer:
{req.model_answer}

Rules:
- Compare MEANING not exact wording
- Consider synonyms and paraphrasing
- Ignore minor grammar mistakes

Return ONLY JSON:
{{
  "is_correct": true or false,
  "similarity_score": 0-100,
  "feedback": "short feedback in {req.lang}"
}}
"""

    system_msg = f"You are an expert teacher evaluating answers in {req.lang}."

    ai_result = call_openrouter_safe(prompt, system_msg)

    # إذا AI رجع نتيجة صحيحة
    if (
        ai_result
        and isinstance(ai_result, dict)
        and all(k in ai_result for k in ["is_correct", "similarity_score", "feedback"])
    ):
        return ai_result

    # Fallback مضمون
    return simple_text_comparison(
        req.student_answer,
        req.model_answer,
        req.lang
    )

# # # # # # # # # # # # # # # # # # # 
# open the server 
# uvicorn main:app --reload --port 8001
# # # # # # # # # # # # # # # # # # # 
