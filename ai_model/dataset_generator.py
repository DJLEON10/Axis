"""
Generador de Dataset Sintetico Clínico y Social Balanceado
Genera 2,500 casos distribuidos equilibradamente entre las 5 dimensiones
para que la IA aprenda a priorizar dinámicamente según el perfil real de cada habitante.
"""

import numpy as np
import pandas as pd
import random

def generate_balanced_data(samples_per_class=500, random_state=42):
    np.random.seed(random_state)
    random.seed(random_state)
    
    data = []
    classes = ['medica', 'psiquiatrica', 'psicologica', 'familiar', 'laboral']
    
    for target in classes:
        for _ in range(samples_per_class):
            # Por defecto valores base bajos/moderados
            heridas_graves = 0
            dolor_movilidad = np.random.randint(0, 4)
            sintomas_respiratorios = 0
            nutri_num = np.random.choice([0, 1], p=[0.5, 0.5])
            
            alucinaciones_delirios = 0
            riesgo_suicida_agresividad = 0
            frecuencia_num = np.random.choice([0, 1, 2], p=[0.5, 0.3, 0.2])
            abstinencia_severa = 0
            antecedente_psiquiatrico = 0
            
            etapa_cambio = np.random.choice([2, 3, 4])
            nivel_depresion = np.random.choice([1, 2])
            adherencia_normas = np.random.choice([3, 4, 5])
            
            contacto_num = np.random.choice([0, 1])
            deseo_revinculacion = np.random.choice([0, 1])
            violencia_familiar = 0
            familiares_disponibles = 0
            
            edu_num = np.random.choice([1, 2])
            sabe_leer = 1
            disposicion_trabajo = np.random.choice([0, 1])
            
            # --- Perfil 1: Prioridad MÉDICA ---
            if target == 'medica':
                heridas_graves = 1 if np.random.rand() < 0.75 else 0
                dolor_movilidad = np.random.randint(6, 11)
                sintomas_respiratorios = 1 if np.random.rand() < 0.5 else 0
                nutri_num = np.random.choice([1, 2], p=[0.4, 0.6])
                
            # --- Perfil 2: Prioridad PSIQUIÁTRICA ---
            elif target == 'psiquiatrica':
                alucinaciones_delirios = 1 if np.random.rand() < 0.70 else 0
                riesgo_suicida_agresividad = np.random.choice([2, 3], p=[0.5, 0.5])
                frecuencia_num = np.random.choice([2, 3], p=[0.3, 0.7])
                abstinencia_severa = 1 if np.random.rand() < 0.60 else 0
                antecedente_psiquiatrico = 1 if np.random.rand() < 0.65 else 0
                
            # --- Perfil 3: Prioridad PSICOLÓGICA ---
            elif target == 'psicologica':
                nivel_depresion = np.random.choice([4, 5], p=[0.4, 0.6])
                etapa_cambio = np.random.choice([1, 2], p=[0.5, 0.5]) # Resistencia o duda emocional
                adherencia_normas = np.random.choice([1, 2], p=[0.5, 0.5])
                dolor_movilidad = np.random.randint(0, 3)
                heridas_graves = 0
                alucinaciones_delirios = 0
                
            # --- Perfil 4: Prioridad FAMILIAR (Revinculación) ---
            elif target == 'familiar':
                deseo_revinculacion = 1
                familiares_disponibles = 1
                contacto_num = np.random.choice([1, 2], p=[0.4, 0.6])
                violencia_familiar = 0
                heridas_graves = 0
                alucinaciones_delirios = 0
                dolor_movilidad = np.random.randint(0, 3)
                riesgo_suicida_agresividad = 0
                
            # --- Perfil 5: Prioridad LABORAL (Inserción y Autosostenibilidad) ---
            elif target == 'laboral':
                disposicion_trabajo = 1
                sabe_leer = 1
                edu_num = np.random.choice([2, 3, 4], p=[0.5, 0.35, 0.15]) # Bachiller, técnico o profesional
                etapa_cambio = np.random.choice([4, 5], p=[0.5, 0.5]) # Acción o mantenimiento
                heridas_graves = 0
                dolor_movilidad = np.random.randint(0, 2)
                sintomas_respiratorios = 0
                alucinaciones_delirios = 0
                riesgo_suicida_agresividad = 0
                frecuencia_num = np.random.choice([0, 1], p=[0.7, 0.3])
                abstinencia_severa = 0
                nivel_depresion = np.random.choice([1, 2])
            
            row = {
                'heridas_graves': heridas_graves,
                'dolor_movilidad': dolor_movilidad,
                'sintomas_respiratorios': sintomas_respiratorios,
                'nutri_num': nutri_num,
                'alucinaciones_delirios': alucinaciones_delirios,
                'riesgo_suicida_agresividad': riesgo_suicida_agresividad,
                'frecuencia_num': frecuencia_num,
                'abstinencia_severa': abstinencia_severa,
                'antecedente_psiquiatrico': antecedente_psiquiatrico,
                'etapa_cambio': etapa_cambio,
                'nivel_depresion': nivel_depresion,
                'adherencia_normas': adherencia_normas,
                'contacto_num': contacto_num,
                'deseo_revinculacion': deseo_revinculacion,
                'violencia_familiar': violencia_familiar,
                'familiares_disponibles': familiares_disponibles,
                'edu_num': edu_num,
                'sabe_leer': sabe_leer,
                'disposicion_trabajo': disposicion_trabajo,
                'target_ruta': target
            }
            data.append(row)
            
    df = pd.DataFrame(data)
    # Mezclar filas aleatoriamente
    df = df.sample(frac=1, random_state=random_state).reset_index(drop=True)
    return df

if __name__ == '__main__':
    df = generate_balanced_data()
    df.to_csv('ai_model/dataset_caracterizacion.csv', index=False)
    print(f"Dataset generado con {len(df)} registros balanceados.")
    print("Distribucion de clases equilibrada:")
    print(df['target_ruta'].value_counts())
