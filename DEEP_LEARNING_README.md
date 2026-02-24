# Expense Tracker with Deep Learning AI

A full-stack expense tracking application with **AI-powered automatic categorization** using LSTM neural networks.

## 🎯 Features

- ✅ **Add, Edit, Delete expenses** with full CRUD operations
- ✅ **AI-powered category prediction** - Automatic categorization based on description
- ✅ **Real-time suggestions** - As you type, AI predicts the category
- ✅ **Monthly reports & analytics** - View spending by category
- ✅ **Deep Learning Model** - LSTM neural network trained on your data
- ✅ **100% Local Processing** - No API keys, no cloud dependencies
- ✅ **Beautiful UI** - Teenage Engineering–inspired design
- ✅ **Database Integration** - MySQL/MariaDB backend

## 🚀 Quick Start

### Prerequisites
- XAMPP (Apache + PHP + MySQL)
- Python 3.9+
- Windows (or modify batch files for other OS)

### Installation

1. **Navigate to project:**
```bash
cd c:\xampp\htdocs\expense_tracker
```

2. **Install Python dependencies:**
```bash
pip install -r ml/requirements.txt
```

3. **Train the AI model (first time only):**
```bash
python ml/train_model.py
```

4. **Start the ML API server** (keep running in background):
```bash
python ml/model_server.py
```

Or on Windows, simply double-click: `start_ml.bat`

5. **Start XAMPP:**
- Open XAMPP Control Panel
- Start Apache and MySQL

6. **Open application:**
```
http://localhost/expense_tracker/
```

## 📁 Project Structure

```
expense_tracker/
├── add.php                    # Add expense form (with AI)
├── edit.php                   # Edit expense
├── index.php                  # View all expenses
├── reports.php                # Monthly reports
├── css/
│   └── style.css             # Styling (Teenage Engineering theme)
├── includes/
│   ├── db_connect.php        # Database connection
│   └── ml_helper.php         # AI integration helper
├── ml/                        # Machine Learning
│   ├── train_model.py        # LSTM model training
│   ├── model_server.py       # Flask API server
│   ├── requirements.txt       # Python dependencies
│   ├── models/               # Trained models (generated)
│   └── README.md             # ML documentation
├── start_ml.bat              # Quick start script (Windows)
└── train_model.bat           # Model training script (Windows)
```

## 🤖 Deep Learning Architecture

### Neural Network:
```
Text Input (Description)
    ↓
Embedding (5000 vocab, 128 dimensions)
    ↓
LSTM Layer 1 (64 units)
    ↓
LSTM Layer 2 (32 units)
    ↓
Dense Layers (64 → 32 units)
    ↓
Output (8 categories: Food, Transport, Bills, etc.)
```

**Technology Stack:**
- **TensorFlow/Keras** - Deep Learning
- **Scikit-learn** - Text preprocessing
- **Flask** - API server
- **LSTM** - Sequential text processing
- **Embedding** - Text vectorization

## 📊 How AI Works

1. **User types description**: "coffee at starbucks"
2. **JavaScript sends to API**: Debounced request (500ms)
3. **LSTM model processes**: Tokenizes and predicts
4. **Real-time suggestion**: Shows "Food" with 95% confidence
5. **User can accept/override**: Select suggested category or keep manual

## 🔌 API Endpoints

### Predict Category
```bash
curl -X POST http://127.0.0.1:5000/api/predict \
  -H "Content-Type: application/json" \
  -d '{"description": "coffee at starbucks"}'
```

Response:
```json
{
    "success": true,
    "category": "Food",
    "confidence": 0.9543
}
```

### Get Categories
```bash
curl http://127.0.0.1:5000/api/categories
```

### Health Check
```bash
curl http://127.0.0.1:5000/api/health
```

See `ml/README.md` for complete API documentation.

## 🎓 Categories

The AI recognizes these expense categories:
- 🍔 **Food** - Restaurants, groceries, dining
- 🚌 **Transport** - Uber, taxi, gas, bus
- 💡 **Bills** - Electricity, internet, utilities
- 🎬 **Entertainment** - Movies, games, subscriptions
- 🛍️ **Shopping** - Clothes, electronics, stores
- 💊 **Health** - Medical, gym, pharmacy
- 🎓 **Education** - Courses, books, training
- 🔖 **Other** - Miscellaneous expenses

## 📈 Model Performance

- **Accuracy**: 85-95% (depends on training data)
- **Prediction Speed**: 100-200ms per request
- **Training Time**: 5-10 seconds
- **Memory Usage**: ~200MB
- **Model Size**: ~2-3MB

## 🛠️ Troubleshooting

### "ModuleNotFoundError: No module named 'tensorflow'"
```bash
pip install --upgrade -r ml/requirements.txt
```

### "Connection refused on port 5000"
- Ensure `python ml/model_server.py` is running
- Check port 5000 not in use: `netstat -ano | findstr :5000`

### "Model not found" on first use
```bash
python ml/train_model.py
```

### Low accuracy predictions
- Add more expense data to database
- Retrain: `python ml/train_model.py`
- Ensure diverse descriptions

See `ml/README.md` for detailed troubleshooting.

## 🔐 Security & Privacy

✅ **100% Local Processing**
- All data stays on your machine
- No internet connection required
- No API keys or external services
- Complete data privacy

## 📝 Database Schema

```sql
CREATE TABLE expenses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    category VARCHAR(50),
    description VARCHAR(255),
    amount DECIMAL(10, 2),
    expense_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## 🚀 Workflow Example

1. **Add Expense**
   - Type: "lunch with colleagues"
   - AI suggests: Food (92% confident)
   - Amount: ₹500
   - Submit

2. **View**
   - All expenses listed in table
   - Category with emoji badge
   - Edit or delete actions

3. **Reports**
   - Select month
   - See breakdown by category
   - View percentages and totals

## 📚 Learning Resources

- [TensorFlow LSTM](https://www.tensorflow.org/guide/keras/rnn)
- [Text Classification with LSTM](https://keras.io/examples/nlp/text_classification_from_scratch/)
- [Flask REST APIs](https://flask.palletsprojects.com/)

## 🔄 Retraining the Model

Monitor your expense data and retrain periodically:

```bash
python ml/train_model.py
```

Or via API:
```bash
curl -X POST http://127.0.0.1:5000/api/retrain
```

## 📝 Environment Variables (Optional)

Create `.env` file:
```
DB_HOST=localhost
DB_NAME=expense_db
DB_USER=root
DB_PASS=your_password
```

## 📦 Dependencies

See `ml/requirements.txt` for complete list:
- TensorFlow 2.13.0
- NumPy 1.24.3
- Pandas 2.0.3
- Scikit-learn 1.3.0
- Flask 2.3.2

## 🤝 Contributing

Feel free to fork, modify, and enhance the project!

## 📄 License

Open source - feel free to use and modify.

---

## 🎯 Next Steps

1. Clone/Download the repository
2. Install dependencies: `pip install -r ml/requirements.txt`
3. Train AI model: `python ml/train_model.py`
4. Start server: `python ml/model_server.py` (or `start_ml.bat` on Windows)
5. Open http://localhost/expense_tracker/
6. Start tracking expenses with AI!

**Happy expense tracking! 🚀**
