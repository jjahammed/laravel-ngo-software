@echo off
REM Laravel Scheduler - run every 1 minute via Windows Task Scheduler
cd /d C:\xampp\htdocs\project
C:\xampp\php\php.exe artisan schedule:run >> storage\logs\scheduler.log 2>&1
