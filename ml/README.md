# Deep Learning Integration for Expense Tracker

## Overview
This project now includes **AI-powered expense categorization** using Deep Learning (LSTM Neural Networks). The system automatically predicts expense categories based on the description text.

## Architecture

```
├── ml/
│   ├── train_model.py          # Neural Network training script
│   ├── model_server.py         # Flask API server for predictions
│   ├── requirements.txt        # Python dependencies
│   ├── models/                 # Trained model storage
│   │   ├── expense_category_model.h5      # Trained neural network
│   │   ├── tokenizer.pkl                  # Text tokenizer
│   │   └── label_encoder.pkl              # Category encoder
│   └── data/                   # Data storage
│
├── includes/
│   └── ml_helper.php           # PHP integration helper
│
└── add.php                     # Updated with AI predictions
```

## Features

✨ **Key Features:**
- 🤖 Automatic category prediction while user types
- 🧠 LSTM Neural Network with 2 layers
- 📊 Learns from your expense history
- ⚡ Real-time suggestions (500ms debounce)
- 🎯 Confidence scoring for each prediction
- 🔄 Can be retrained with new data
- 📱 Works completely offline (no API keys)

## Installation & Setup

### Step 1: Install Python Dependencies

```bash
cd c:\xampp\htdocs\expense_tracker
pip install -r ml/requirements.txt
```

**Dependencies:**
- TensorFlow 2.13.0 (Deep Learning framework)
- NumPy (Numerical computing)
- Pandas (Data analysis)
- Scikit-learn (Machine learning utilities)
- Flask (API server)
- Flask-CORS (Cross-origin support)

### Step 2: Train the Model

```bash
cd c:\xampp\htdocs\expense_tracker
python ml/train_model.py
```

**What happens:**
1. Fetches expense data from your database (or uses sample data if empty)
2. Preprocesses and tokenizes descriptions
3. Builds and trains an LSTM neural network
4. Evaluates model accuracy
5. Saves model, tokenizer, and label encoder

**Expected Output:**
```
============================================================
Starting Deep Learning Model Training
============================================================

[1/5] Fetching training data...
✓ Total records: 50

[2/5] Preparing and cleaning data...

[3/5] Encoding categories...
✓ Categories: ['Bills', 'Education', 'Entertainment', 'Food', 'Health', 'Other', 'Shopping', 'Transport']

[4/5] Tokenizing text descriptions...
✓ Tokenizer vocab size: 120

[5/5] Building and training neural network...

Model Summary:
...

Training in progress...
Epoch 1/50
...

============================================================
Test Accuracy: 95.23%
Test Loss: 0.1234

✓ Training complete!
```

### Step 3: Start the ML API Server

In a new terminal (keep it running):

```bash
cd c:\xampp\htdocs\expense_tracker
python ml/model_server.py
```

**Expected Output:**
```
============================================================
Starting Expense Tracker ML API Server
============================================================

Server running at: http://localhost:5000

Available endpoints:
  POST   /api/predict           - Predict single category
  POST   /api/predict-batch     - Predict multiple categories
  GET    /api/categories        - Get all categories
  GET    /api/health            - Health check
  POST   /api/retrain           - Retrain the model
```

### Step 4: Use the Expense Tracker

1. Open your browser: `http://localhost/expense_tracker/`
2. Navigate to **"Add New Expense"**
3. Start typing the description (e.g., "coffee at starbucks")
4. Watch as AI predicts the category in real-time!
5. Accept the suggestion or manually select

---

## API Documentation

### 1. Predict Single Category
**Endpoint:** `POST /api/predict`

**Request:**
```json
{
    "description": "coffee at starbucks"
}
```

**Response:**
```json
{
    "success": true,
    "category": "Food",
    "confidence": 0.9543,
    "description": "coffee at starbucks"
}
```

### 2. Predict Multiple Categories
**Endpoint:** `POST /api/predict-batch`

**Request:**
```json
{
    "descriptions": [
        "coffee at starbucks",
        "uber ride home",
        "netflix subscription"
    ]
}
```

**Response:**
```json
{
    "success": true,
    "predictions": [
        {"description": "coffee at starbucks", "category": "Food", "confidence": 0.9543},
        {"description": "uber ride home", "category": "Transport", "confidence": 0.8921},
        {"description": "netflix subscription", "category": "Entertainment", "confidence": 0.9876}
    ],
    "count": 3
}
```

### 3. Get All Categories
**Endpoint:** `GET /api/categories`

**Response:**
```json
{
    "success": true,
    "categories": ["Bills", "Education", "Entertainment", "Food", "Health", "Other", "Shopping", "Transport"],
    "count": 8
}
```

### 4. Health Check
**Endpoint:** `GET /api/health`

**Response:**
```json
{
    "status": "online",
    "service": "Expense Tracker ML API",
    "version": "1.0.0"
}
```

### 5. Retrain Model
**Endpoint:** `POST /api/retrain`

Trigger model retraining with new data from database.

---

## Model Architecture

### Neural Network Structure:
```
Input Layer
    ↓
Embedding Layer (5000 vocab, 128 dims)
    ↓
LSTM Layer 1 (64 units, return_sequences=True)
    ↓
Dropout (0.2)
    ↓
LSTM Layer 2 (32 units)
    ↓
Dropout (0.2)
    ↓
Dense Layer 1 (64 units, ReLU activation)
    ↓
Dropout (0.3)
    ↓
Dense Layer 2 (32 units, ReLU activation)
    ↓
Output Layer (softmax, 8 categories)
```

**Why LSTM?**
- Handles sequential text data
- Captures long-range dependencies in descriptions
- Better than simple neural networks for NLP
- Perfect for short to medium text (expense descriptions)

---

## Troubleshooting

### Issue: "Model not found"
**Solution:** Run `python ml/train_model.py` to train the model first.

### Issue: "Connection refused on port 5000"
**Solution:** 
- Make sure Flask server is running: `python ml/model_server.py`
- Check that port 5000 is not in use: `netstat -ano | findstr :5000`

### Issue: "Low accuracy predictions"
**Solution:** 
- You need more training data (at least 30+ samples)
- Add more diverse expense descriptions
- Retrain: `python ml/train_model.py`

### Issue: "ModuleNotFoundError"
**Solution:** Reinstall dependencies:
```bash
pip install --upgrade -r ml/requirements.txt
```

### Issue: "ML suggestions not appearing"
**Solution:**
- Type description with at least 5 characters
- Wait 500ms after typing (debounce window)
- Check browser console for errors (F12)
- Verify Flask server is running

---

## Retraining with New Data

As you add more expenses, you can retrain the model:

```bash
python ml/train_model.py
```

Or via API:
```bash
curl -X POST http://127.0.0.1:5000/api/retrain
```

---

## Performance Notes

- **Prediction Speed:** ~100-200ms per request
- **Memory Usage:** ~200MB when server is running
- **Model Size:** ~2-3MB
- **Training Time:** ~5-10 seconds (depends on data size)
- **Accuracy:** Typically 85-95% with good training data

---

## Security & Privacy

✅ **100% Local:**
- No data is sent to external servers
- No API keys required
- No cloud dependencies
- Complete control over your data

---

## Future Enhancements

Potential features to add:
- [ ] Multi-language support
- [ ] Category confidence threshold tuning
- [ ] Transfer learning with pre-trained models
- [ ] Anomaly detection for unusual expenses
- [ ] Spending trend prediction
- [ ] Budget recommendations

---

## Quick Start Batch Files (Windows)

Create `start_ml.bat` for easy startup:

```batch
@echo off
cd /d c:\xampp\htdocs\expense_tracker
echo Training model first time...
python ml/train_model.py
echo.
echo Starting ML API server...
python ml/model_server.py
pause
```

---

## Support

For issues or questions:
1. Check error logs: `python ml/model_server.py` output
2. Verify database has expense data
3. Ensure all Python packages are installed
4. Check port 5000 availability

---

**Happy expense tracking with AI! 🚀**
