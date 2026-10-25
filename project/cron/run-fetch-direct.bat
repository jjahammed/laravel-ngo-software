@echo off
REM Direct fetch - run every 30 minutes via Windows Task Scheduler (alternative to scheduler)
cd /d C:\xampp\htdocs\project
C:\xampp\php\php.exe artisan news:gemini-fetch >> storage\logs\gemini-news-cron.log 2>&1
