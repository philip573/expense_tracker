@echo off
REM Expense Tracker ML Setup and Server Startup Script
REM This script trains the model and starts the Flask API server

setlocal enabledelayedexpansion

cd /d c:\xampp\htdocs\expense_tracker

echo.
echo ========================================================
echo Expense Tracker - Deep Learning Setup
echo ========================================================
echo.

REM Check if Python is installed
python --version >nul 2>&1
if errorlevel 1 (
    echo ERROR: Python is not installed or not in PATH
    echo Please install Python 3.9+ from https://www.python.org
    pause
    exit /b 1
)

echo [1/3] Checking Python dependencies...
pip show tensorflow >nul 2>&1
if errorlevel 1 (
    echo Installing required packages...
    pip install -r ml/requirements.txt
    if errorlevel 1 (
        echo ERROR: Failed to install dependencies
        pause
        exit /b 1
    )
)

echo [2/3] Training Deep Learning model...
python ml/train_model.py
if errorlevel 1 (
    echo WARNING: Model training encountered an issue
    echo Continuing with model server startup...
)

echo.
echo [3/3] Starting Flask API server...
echo.
echo ========================================================
echo ML API Server is starting...
echo Server will be available at: http://127.0.0.1:5000
echo ========================================================
echo.
echo Keep this window open while using the expense tracker.
echo Press Ctrl+C to stop the server.
echo.

python ml/model_server.py

if errorlevel 1 (
    echo.
    echo ERROR: Failed to start ML server
    pause
)
