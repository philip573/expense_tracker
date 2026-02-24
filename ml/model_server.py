"""
Flask API Server for Expense Category Prediction
Provides REST API endpoints for the PHP application to get AI predictions
"""

import os
import sys
from flask import Flask, request, jsonify
from flask_cors import CORS
from train_model import ExpenseCategoryModel
import logging

# Setup logging
logging.basicConfig(level=logging.INFO)
logger = logging.getLogger(__name__)

app = Flask(__name__)
CORS(app)

# Global model instance
model = ExpenseCategoryModel()

@app.before_request
def load_model_on_startup():
    """Load model on first request"""
    if not hasattr(app, 'model_loaded'):
        global model
        logger.info("Loading ML model...")
        if model.load_model():
            app.model_loaded = True
            logger.info("✓ Model loaded successfully")
        else:
            logger.warning("⚠ Model not found, training new model...")
            model.train(epochs=30, batch_size=16)
            app.model_loaded = True

@app.route('/api/predict', methods=['POST'])
def predict_category():
    """
    Predict expense category based on description
    
    Request JSON:
    {
        "description": "coffee at starbucks"
    }
    
    Response JSON:
    {
        "success": true,
        "category": "Food",
        "confidence": 0.95,
        "description": "coffee at starbucks"
    }
    """
    try:
        data = request.get_json()
        
        if not data or 'description' not in data:
            return jsonify({
                'success': False,
                'error': 'Missing description field'
            }), 400
        
        description = data.get('description', '').strip()
        
        if len(description) == 0:
            return jsonify({
                'success': False,
                'error': 'Description cannot be empty'
            }), 400
        
        # Make prediction
        logger.info(f"Predicting category for: {description}")
        category, confidence = model.predict(description)
        
        if category is None:
            return jsonify({
                'success': False,
                'error': 'Prediction failed'
            }), 500
        
        return jsonify({
            'success': True,
            'category': category,
            'confidence': round(float(confidence), 4),
            'description': description
        }), 200
        
    except Exception as e:
        logger.error(f"Error in predict endpoint: {str(e)}")
        return jsonify({
            'success': False,
            'error': str(e)
        }), 500

@app.route('/api/predict-batch', methods=['POST'])
def predict_batch():
    """
    Predict categories for multiple descriptions
    
    Request JSON:
    {
        "descriptions": [
            "coffee at starbucks",
            "uber ride",
            "netflix subscription"
        ]
    }
    
    Response JSON:
    {
        "success": true,
        "predictions": [
            {"description": "...", "category": "...", "confidence": 0.95},
            ...
        ]
    }
    """
    try:
        data = request.get_json()
        
        if not data or 'descriptions' not in data:
            return jsonify({
                'success': False,
                'error': 'Missing descriptions field'
            }), 400
        
        descriptions = data.get('descriptions', [])
        
        if not isinstance(descriptions, list) or len(descriptions) == 0:
            return jsonify({
                'success': False,
                'error': 'descriptions must be a non-empty array'
            }), 400
        
        predictions = []
        for desc in descriptions:
            if isinstance(desc, str) and len(desc.strip()) > 0:
                category, confidence = model.predict(desc.strip())
                if category:
                    predictions.append({
                        'description': desc.strip(),
                        'category': category,
                        'confidence': round(float(confidence), 4)
                    })
        
        return jsonify({
            'success': True,
            'predictions': predictions,
            'count': len(predictions)
        }), 200
        
    except Exception as e:
        logger.error(f"Error in predict-batch endpoint: {str(e)}")
        return jsonify({
            'success': False,
            'error': str(e)
        }), 500

@app.route('/api/categories', methods=['GET'])
def get_categories():
    """Get all available expense categories"""
    try:
        if model.label_encoder is None:
            model.load_model()
        
        if model.label_encoder is not None:
            categories = list(model.label_encoder.classes_)
        else:
            categories = [
                'Food', 'Transport', 'Bills', 'Entertainment',
                'Shopping', 'Health', 'Education', 'Other'
            ]
        
        return jsonify({
            'success': True,
            'categories': categories,
            'count': len(categories)
        }), 200
        
    except Exception as e:
        logger.error(f"Error in categories endpoint: {str(e)}")
        return jsonify({
            'success': False,
            'error': str(e)
        }), 500

@app.route('/api/health', methods=['GET'])
def health_check():
    """Health check endpoint"""
    return jsonify({
        'status': 'online',
        'service': 'Expense Tracker ML API',
        'version': '1.0.0'
    }), 200

@app.route('/api/retrain', methods=['POST'])
def retrain_model():
    """Retrain model with new data"""
    try:
        logger.info("Starting model retraining...")
        global model
        model = ExpenseCategoryModel()
        model.train(epochs=30, batch_size=16)
        
        return jsonify({
            'success': True,
            'message': 'Model retrained successfully'
        }), 200
        
    except Exception as e:
        logger.error(f"Error retraining model: {str(e)}")
        return jsonify({
            'success': False,
            'error': str(e)
        }), 500

if __name__ == '__main__':
    print("\n" + "="*60)
    print("Starting Expense Tracker ML API Server")
    print("="*60)
    print("\nServer running at: http://localhost:5000")
    print("\nAvailable endpoints:")
    print("  POST   /api/predict           - Predict single category")
    print("  POST   /api/predict-batch     - Predict multiple categories")
    print("  GET    /api/categories        - Get all categories")
    print("  GET    /api/health            - Health check")
    print("  POST   /api/retrain           - Retrain the model")
    print("\n" + "="*60 + "\n")
    
    app.run(host='127.0.0.1', port=5000, debug=False)
