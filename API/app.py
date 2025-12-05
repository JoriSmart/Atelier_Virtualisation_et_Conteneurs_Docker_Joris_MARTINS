"""
API Python avec accès à la base de données
Routes: /status et /items
Configuration externalisée via variables d'environnement
"""
import os
from flask import Flask, jsonify
import mysql.connector
from mysql.connector import Error

app = Flask(__name__)

# Configuration via variables d'environnement
DB_CONFIG = {
    'host': os.getenv('DB_HOST', 'localhost'),
    'port': int(os.getenv('DB_PORT', 3306)),
    'user': os.getenv('DB_USER', 'root'),
    'password': os.getenv('DB_PASSWORD', ''),
    'database': os.getenv('DB_NAME', 'api_db')
}

HTTP_PORT = int(os.getenv('HTTP_PORT', 5000))
HTTP_HOST = os.getenv('HTTP_HOST', '0.0.0.0')


def get_db_connection():
    """Établit une connexion à la base de données."""
    try:
        connection = mysql.connector.connect(**DB_CONFIG)
        if connection.is_connected():
            return connection
    except Error as e:
        print(f"Erreur de connexion à la base de données: {e}")
        return None


@app.route('/status', methods=['GET'])
def status():
    """Route de statut de l'API."""
    connection = get_db_connection()
    if connection:
        connection.close()
        return jsonify({
            'status': 'ok',
            'message': 'API is running',
            'database': 'connected'
        }), 200
    else:
        return jsonify({
            'status': 'error',
            'message': 'API is running',
            'database': 'disconnected'
        }), 500


@app.route('/items', methods=['GET'])
def items():
    """Route pour récupérer les éléments de la base de données."""
    connection = get_db_connection()
    
    if not connection:
        return jsonify({
            'error': 'Unable to connect to database',
            'items': []
        }), 500
    
    try:
        cursor = connection.cursor(dictionary=True)
        
        # Vérifier si la table existe et créer si nécessaire
        cursor.execute("""
            CREATE TABLE IF NOT EXISTS items (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                description TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        """)
        connection.commit()
        
        # Récupérer les éléments
        cursor.execute("SELECT id, name, description, created_at FROM items")
        items_list = cursor.fetchall()
        
        return jsonify({
            'success': True,
            'items': items_list,
            'count': len(items_list)
        }), 200
    
    except Error as e:
        return jsonify({
            'error': str(e),
            'items': []
        }), 500
    
    finally:
        if connection.is_connected():
            cursor.close()
            connection.close()


@app.route('/items', methods=['POST'])
def add_item():
    """Route pour ajouter un nouvel élément."""
    from flask import request
    
    connection = get_db_connection()
    
    if not connection:
        return jsonify({
            'error': 'Unable to connect to database'
        }), 500
    
    try:
        data = request.get_json()
        name = data.get('name')
        description = data.get('description', '')
        
        if not name:
            return jsonify({'error': 'Name is required'}), 400
        
        cursor = connection.cursor()
        cursor.execute(
            "INSERT INTO items (name, description) VALUES (%s, %s)",
            (name, description)
        )
        connection.commit()
        
        return jsonify({
            'success': True,
            'id': cursor.lastrowid,
            'message': 'Item added successfully'
        }), 201
    
    except Error as e:
        return jsonify({
            'error': str(e)
        }), 500
    
    finally:
        if connection.is_connected():
            cursor.close()
            connection.close()


@app.route('/health', methods=['GET'])
def health():
    """Route pour les checks de santé (healthcheck)."""
    return jsonify({'status': 'healthy'}), 200


if __name__ == '__main__':
    app.run(host=HTTP_HOST, port=HTTP_PORT, debug=False)
