# AI Microservice (FastAPI) for Laravel LMS

## تشغيل محلي

1. انتقل لمجلد المشروع:
```bash
cd lms-ai-service
```

2. إنشاء بيئة افتراضية وتفعيلها:
```bash
python -m venv .venv
source .venv/bin/activate  # على ويندوز: .venv\Scripts\activate
```

3. تثبيت المتطلبات:
```bash
pip install -r requirements.txt
```

4. نسخ ملف البيئة وتعديله:
```bash
cp .env.example .env
# افتح .env وعدّل AI_SERVICE_KEY (مثلاً super-secret-ai-key)
```

5. تشغيل الخادم:
```bash
uvicorn main:app --reload --host 0.0.0.0 --port 8001
```

## اختبار سريع
```bash
curl -X GET http://127.0.0.1:8001/health
```

---

## تشغيل مع Docker
```bash
docker build -t ai-service .
docker run -p 8001:8001 --env-file .env ai-service
```

