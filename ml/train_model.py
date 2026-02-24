"""
Deep Learning Model for Expense Category Prediction
Trains a Neural Network to predict expense categories based on description text
"""

import os
import sys
import numpy as np
import pandas as pd
import pickle
import json
from datetime import datetime

# ML Libraries
from sklearn.preprocessing import LabelEncoder
from sklearn.feature_extraction.text import TfidfVectorizer
from sklearn.model_selection import train_test_split
import tensorflow as tf
from tensorflow import keras
from tensorflow.keras import layers, models
from tensorflow.keras.preprocessing.text import Tokenizer
from tensorflow.keras.preprocessing.sequence import pad_sequences

# Database connection
import mysql.connector
from mysql.connector import Error

class ExpenseCategoryModel:
    def __init__(self):
        self.model = None
        self.tokenizer = None
        self.label_encoder = None
        self.max_length = 50
        self.vocab_size = 5000
        self.model_path = 'ml/models/expense_category_model.h5'
        self.tokenizer_path = 'ml/models/tokenizer.pkl'
        self.label_encoder_path = 'ml/models/label_encoder.pkl'
        self.ensure_directories()
        
    def ensure_directories(self):
        """Create necessary directories"""
        os.makedirs('ml/models', exist_ok=True)
        os.makedirs('ml/data', exist_ok=True)
        
    def get_db_connection(self):
        """Connect to MySQL database"""
        try:
            connection = mysql.connector.connect(
                host='localhost',
                database='expense_db',
                user='root',
                password=''
            )
            return connection
        except Error as e:
            print(f"Error connecting to MySQL: {e}")
            return None
    
    def fetch_training_data(self):
        """Fetch expense data from database"""
        connection = self.get_db_connection()
        if not connection:
            print("Using sample data for training...")
            return self.get_sample_data()
        
        try:
            cursor = connection.cursor(dictionary=True)
            query = "SELECT description, category FROM expenses WHERE category IS NOT NULL AND description IS NOT NULL"
            cursor.execute(query)
            data = cursor.fetchall()
            cursor.close()
            connection.close()
            
            if len(data) > 0:
                print(f"Loaded {len(data)} records from database")
                return data
            else:
                print("No data in database, using sample data...")
                return self.get_sample_data()
        except Error as e:
            print(f"Error fetching data: {e}")
            return self.get_sample_data()
    
    def get_sample_data(self):
        """Generate sample training data"""
        sample_data = [
            {'description': 'McDonald breakfast meal', 'category': 'Food'},
            {'description': 'Starbucks coffee latte', 'category': 'Food'},
            {'description': 'Pizza restaurant dinner', 'category': 'Food'},
            {'description': 'Grocery store vegetables', 'category': 'Food'},
            {'description': 'Uber taxi ride home', 'category': 'Transport'},
            {'description': 'Bus pass monthly subscription', 'category': 'Transport'},
            {'description': 'Gas station fuel', 'category': 'Transport'},
            {'description': 'Train ticket booking', 'category': 'Transport'},
            {'description': 'Netflix subscription', 'category': 'Entertainment'},
            {'description': 'Movie theater tickets', 'category': 'Entertainment'},
            {'description': 'Concert tickets live show', 'category': 'Entertainment'},
            {'description': 'Gaming console game purchase', 'category': 'Entertainment'},
            {'description': 'Amazon shopping clothes', 'category': 'Shopping'},
            {'description': 'Mall shopping spree', 'category': 'Shopping'},
            {'description': 'Electronics store laptop', 'category': 'Shopping'},
            {'description': 'Fashion store bag purchase', 'category': 'Shopping'},
            {'description': 'Hospital medical checkup', 'category': 'Health'},
            {'description': 'Pharmacy medicine prescription', 'category': 'Health'},
            {'description': 'Doctor appointment consultation', 'category': 'Health'},
            {'description': 'Gym membership fitness', 'category': 'Health'},
            {'description': 'Online course programming', 'category': 'Education'},
            {'description': 'University tuition fees', 'category': 'Education'},
            {'description': 'Book store purchase textbook', 'category': 'Education'},
            {'description': 'Workshop training seminar', 'category': 'Education'},
            {'description': 'Electric bill payment', 'category': 'Bills'},
            {'description': 'Water utility bill', 'category': 'Bills'},
            {'description': 'Internet service provider', 'category': 'Bills'},
            {'description': 'Mobile phone bill monthly', 'category': 'Bills'},
            {'description': 'Random purchase office supplies', 'category': 'Other'},
            {'description': 'Gift store present', 'category': 'Other'},
        ]
        return sample_data
    
    def prepare_data(self, data):
        """Prepare and clean data"""
        descriptions = [str(d['description']).lower() for d in data]
        categories = [d['category'] for d in data]
        
        return descriptions, categories
    
    def build_model(self, input_dim, output_dim):
        """Build neural network model"""
        model = models.Sequential([
            layers.Embedding(self.vocab_size, 128, input_length=self.max_length),
            layers.LSTM(64, return_sequences=True),
            layers.Dropout(0.2),
            layers.LSTM(32),
            layers.Dropout(0.2),
            layers.Dense(64, activation='relu'),
            layers.Dropout(0.3),
            layers.Dense(32, activation='relu'),
            layers.Dense(output_dim, activation='softmax')
        ])
        
        model.compile(
            optimizer='adam',
            loss='sparse_categorical_crossentropy',
            metrics=['accuracy']
        )
        
        return model
    
    def train(self, epochs=50, batch_size=16):
        """Train the model"""
        print("\n" + "="*60)
        print("Starting Deep Learning Model Training")
        print("="*60 + "\n")
        
        # Fetch data
        print("[1/5] Fetching training data...")
        data = self.fetch_training_data()
        print(f"✓ Total records: {len(data)}")
        
        # Prepare data
        print("\n[2/5] Preparing and cleaning data...")
        descriptions, categories = self.prepare_data(data)
        
        # Encode labels
        print("[3/5] Encoding categories...")
        self.label_encoder = LabelEncoder()
        categories_encoded = self.label_encoder.fit_transform(categories)
        print(f"✓ Categories: {list(self.label_encoder.classes_)}")
        
        # Tokenize text
        print("\n[4/5] Tokenizing text descriptions...")
        self.tokenizer = Tokenizer(num_words=self.vocab_size, oov_token="<OOV>")
        self.tokenizer.fit_on_texts(descriptions)
        sequences = self.tokenizer.texts_to_sequences(descriptions)
        padded_sequences = pad_sequences(sequences, maxlen=self.max_length, padding='post')
        print(f"✓ Tokenizer vocab size: {len(self.tokenizer.word_index)}")
        
        # Split data
        X_train, X_test, y_train, y_test = train_test_split(
            padded_sequences, categories_encoded, test_size=0.2, random_state=42
        )
        
        # Build model
        print("\n[5/5] Building and training neural network...")
        output_dim = len(np.unique(categories_encoded))
        self.model = self.build_model(self.vocab_size, output_dim)
        
        print("\nModel Summary:")
        self.model.summary()
        
        # Train
        print("\n\nTraining in progress...")
        history = self.model.fit(
            X_train, y_train,
            epochs=epochs,
            batch_size=batch_size,
            validation_data=(X_test, y_test),
            verbose=1
        )
        
        # Evaluate
        print("\n" + "="*60)
        print("Model Evaluation")
        print("="*60)
        loss, accuracy = self.model.evaluate(X_test, y_test, verbose=0)
        print(f"Test Accuracy: {accuracy * 100:.2f}%")
        print(f"Test Loss: {loss:.4f}")
        
        # Save model and encoders
        self.save_model()
        
        print("\n✓ Training complete!")
        return history
    
    def save_model(self):
        """Save trained model and encoders"""
        print("\n" + "="*60)
        print("Saving Model and Encoders")
        print("="*60)
        
        self.model.save(self.model_path)
        print(f"✓ Model saved: {self.model_path}")
        
        with open(self.tokenizer_path, 'wb') as f:
            pickle.dump(self.tokenizer, f)
        print(f"✓ Tokenizer saved: {self.tokenizer_path}")
        
        with open(self.label_encoder_path, 'wb') as f:
            pickle.dump(self.label_encoder, f)
        print(f"✓ Label encoder saved: {self.label_encoder_path}")
    
    def load_model(self):
        """Load pre-trained model"""
        try:
            self.model = keras.models.load_model(self.model_path)
            with open(self.tokenizer_path, 'rb') as f:
                self.tokenizer = pickle.load(f)
            with open(self.label_encoder_path, 'rb') as f:
                self.label_encoder = pickle.load(f)
            print("✓ Model loaded successfully")
            return True
        except Exception as e:
            print(f"Could not load model: {e}")
            return False
    
    def predict(self, description):
        """Predict category for a given description"""
        if self.model is None or self.tokenizer is None or self.label_encoder is None:
            if not self.load_model():
                return None, 0.0
        
        try:
            # Tokenize input
            sequence = self.tokenizer.texts_to_sequences([description.lower()])
            padded = pad_sequences(sequence, maxlen=self.max_length, padding='post')
            
            # Predict
            prediction = self.model.predict(padded, verbose=0)
            confidence = float(np.max(prediction))
            category_idx = np.argmax(prediction)
            category = self.label_encoder.inverse_transform([category_idx])[0]
            
            return category, confidence
        except Exception as e:
            print(f"Prediction error: {e}")
            return None, 0.0


def main():
    """Main training function"""
    model = ExpenseCategoryModel()
    
    # Check if model exists
    if os.path.exists(model.model_path):
        print("Model already exists. Training a new model will overwrite it.")
        response = input("Continue training? (yes/no): ").strip().lower()
        if response != 'yes':
            print("Training cancelled.")
            return
    
    # Train model
    model.train(epochs=50, batch_size=16)
    
    # Test predictions
    print("\n" + "="*60)
    print("Testing Sample Predictions")
    print("="*60 + "\n")
    
    test_descriptions = [
        "Coffee at Starbucks",
        "Uber taxi ride",
        "Netflix subscription",
        "Books from Amazon",
        "Hospital visit checkup"
    ]
    
    model.load_model()
    for desc in test_descriptions:
        category, confidence = model.predict(desc)
        print(f"Input: '{desc}'")
        print(f"Predicted: {category} ({confidence*100:.1f}% confidence)\n")


if __name__ == "__main__":
    main()
