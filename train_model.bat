@echo off
REM Train the Deep Learning model for expense categorization
REM Run this to train/retrain the neural network with your expense data

setlocal enabledelayedexpansion

cd /d c:\xampp\htdocs\expense_tracker

echo.
echo ========================================================
echo Expense Tracker - Model Training
echo ========================================================
echo.

REM Check if Python is installed
python --version >nul 2>&1
if errorlevel 1 (
    echo ERROR: Python is not installed or not in PATH
    pause
    exit /b 1
)

REM Check dependencies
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

echo Starting model training...
echo.

python ml/train_model.py

if errorlevel 1 (
    echo.
    echo ERROR: Training failed
    pause
) else (
    echo.
    echo ========================================================
    echo Training complete! Model saved successfully.
    echo ========================================================
    echo.
    echo Next step: Run 'start_ml.bat' to start the API server
    echo.
)

pause
