"""
Script de Entrenamiento del Modelo de Rutas de Inserción Social
Entrena un clasificador RandomForest probabilístico usando Scikit-Learn.
"""

import pandas as pd
import numpy as np
import joblib
from sklearn.model_selection import train_test_split
from sklearn.ensemble import RandomForestClassifier
from sklearn.metrics import classification_report, accuracy_score

def train():
    df = pd.read_csv('ai_model/dataset_caracterizacion.csv')
    
    feature_cols = [
        'heridas_graves', 'dolor_movilidad', 'sintomas_respiratorios', 'nutri_num',
        'alucinaciones_delirios', 'riesgo_suicida_agresividad', 'frecuencia_num',
        'abstinencia_severa', 'antecedente_psiquiatrico',
        'etapa_cambio', 'nivel_depresion', 'adherencia_normas',
        'contacto_num', 'deseo_revinculacion', 'violencia_familiar', 'familiares_disponibles',
        'edu_num', 'sabe_leer', 'disposicion_trabajo'
    ]
    
    X = df[feature_cols]
    y = df['target_ruta']
    
    X_train, X_test, y_train, y_test = train_test_split(X, y, test_size=0.2, random_state=42, stratify=y)
    
    clf = RandomForestClassifier(n_estimators=120, max_depth=10, random_state=42)
    clf.fit(X_train, y_train)
    
    y_pred = clf.predict(X_test)
    acc = accuracy_score(y_test, y_pred)
    print(f"Exactitud (Accuracy): {acc * 100:.2f}%")
    print("\nReporte de Clasificación:")
    print(classification_report(y_test, y_pred))
    
    # Guardar modelo y nombres de características
    joblib.dump(clf, 'ai_model/modelo_rutas.joblib')
    joblib.dump(feature_cols, 'ai_model/feature_cols.joblib')
    print("Modelo guardado exitosamente en 'ai_model/modelo_rutas.joblib'")

if __name__ == '__main__':
    train()

