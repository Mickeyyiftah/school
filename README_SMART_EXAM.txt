SMART EXAM MODULE INSTALLATION
==============================

1. Import database/smart_exam_install.sql into your existing school database.
2. Upload all files from this package into your project root.
3. Make sure these folders are writable:
   - uploads/smart_exam/
   - uploads/smart_exam/omr/
   - uploads/smart_exam/ocr/
4. Visit: /smart_exam

Included features:
- OMR exam setup
- OCR exam setup
- Question bank for OMR/OCR
- Exam question list generation
- Phone camera enabled OMR sheet upload form
- OMR answer-string evaluation and analysis
- OCR answer-sheet upload and review queue

Important:
- The phone capture UI is included.
- Full computer-vision bubble detection / handwriting OCR engine is not embedded here.
- The module is structured so you can later connect OpenCV/Tesseract/API based detection without changing the admin workflow.
