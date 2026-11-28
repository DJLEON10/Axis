"""
Script de Inferencia Dinámica de Rutas de Inserción Social
Recibe los datos de la encuesta en formato JSON (o base64:...), calcula las necesidades
específicas en cada una de las 5 dimensiones y utiliza el modelo RandomForest balanceado
para generar un ordenamiento 100% DINÁMICO y personalizado para cada habitante.
"""

import sys
import json
import os
import base64
import warnings
warnings.filterwarnings('ignore')
import numpy as np
import pandas as pd

RUTAS_MAP = {
    'medica': 'Atención Médica y Salud Física',
    'psiquiatrica': 'Atención Psiquiátrica y Adicciones',
    'psicologica': 'Atención Psicológica y Emocional',
    'familiar': 'Revinculación y Apoyo Familiar',
    'laboral': 'Capacitación e Inserción Laboral'
}

def run_inference(data):
    # 1. Extracción y Normalización de Variables
    heridas_graves = 1 if data.get('heridas_graves') in [1, True, '1', 'true'] else 0
    dolor_movilidad = int(data.get('dolor_movilidad', 0))
    sintomas_respiratorios = 1 if data.get('sintomas_respiratorios') in [1, True, '1', 'true'] else 0
    estado_nutricional = data.get('estado_nutricional', 'regular')
    nutri_num = {'desnutricion_severa': 2, 'regular': 1, 'bueno': 0}.get(estado_nutricional, 1)
    
    alucinaciones_delirios = 1 if data.get('alucinaciones_delirios') in [1, True, '1', 'true'] else 0
    riesgo_suicida_agresividad = int(data.get('riesgo_suicida_agresividad', 0))
    sustancia_principal = data.get('sustancia_principal', 'ninguna')
    frecuencia_consumo = data.get('frecuencia_consumo', 'ninguna')
    frecuencia_num = {'varias_al_dia': 3, 'diario': 2, 'semanal': 1, 'abstinente': 0, 'ninguna': 0}.get(frecuencia_consumo, 0)
    abstinencia_severa = 1 if data.get('abstinencia_severa') in [1, True, '1', 'true'] else 0
    antecedente_psiquiatrico = 1 if data.get('antecedente_psiquiatrico') in [1, True, '1', 'true'] else 0
    
    etapa_cambio = int(data.get('etapa_cambio', 2))
    nivel_depresion = int(data.get('nivel_depresion_duelo', 1))
    adherencia_normas = int(data.get('adherencia_normas', 3))
    
    contacto_familiar = data.get('contacto_familiar', 'ninguno')
    contacto_num = {'si_frecuente': 2, 'esporadico': 1, 'ninguno': 0}.get(contacto_familiar, 0)
    deseo_revinculacion = 1 if data.get('deseo_revinculacion') in [1, True, '1', 'true'] else 0
    violencia_familiar = 1 if data.get('violencia_familiar_origen') in [1, True, '1', 'true'] else 0
    familiares_disponibles = 1 if data.get('familiares_disponibles') in [1, True, '1', 'true'] else 0
    
    nivel_educativo = data.get('nivel_educativo', 'ninguno')
    edu_num = {'ninguno': 0, 'primaria': 1, 'secundaria': 2, 'tecnico': 3, 'profesional': 4}.get(nivel_educativo, 0)
    sabe_leer = 1 if data.get('sabe_leer_escribir') in [1, True, '1', 'true'] else 0
    disposicion_trabajo = 1 if data.get('disposicion_trabajo') in [1, True, '1', 'true'] else 0

    # 2. Evaluación de Alertas Críticas (Triaje Inmediato)
    alertas = []
    regla_critica_ruta = None
    
    if heridas_graves == 1:
        alertas.append({
            'nivel': 'critica',
            'titulo': 'Heridas abiertas o infección visible',
            'detalle': 'Presenta lesiones físicas con riesgo de infección severa. Debe ingresar a valoración médica inmediata.'
        })
        regla_critica_ruta = 'medica'
        
    if dolor_movilidad >= 8:
        alertas.append({
            'nivel': 'critica',
            'titulo': 'Dolor físico agudo o movilidad comprometida',
            'detalle': f'Nivel de dolor reportado ({dolor_movilidad}/10). Requiere atención médica inmediata.'
        })
        if not regla_critica_ruta:
            regla_critica_ruta = 'medica'

    if alucinaciones_delirios == 1:
        alertas.append({
            'nivel': 'critica',
            'titulo': 'Posible episodio psicótico activo',
            'detalle': 'El habitante refiere alucinaciones o desconexión con la realidad. Requiere contención psiquiátrica urgente.'
        })
        regla_critica_ruta = 'psiquiatrica'

    if riesgo_suicida_agresividad >= 2:
        alertas.append({
            'nivel': 'critica',
            'titulo': 'Riesgo de auto o heteroagresividad elevado',
            'detalle': 'Conducta agresiva o ideación de daño. Requiere valoración psiquiátrica inmediata.'
        })
        regla_critica_ruta = 'psiquiatrica'

    if abstinencia_severa == 1:
        alertas.append({
            'nivel': 'warning',
            'titulo': 'Síndrome de abstinencia severo',
            'detalle': 'Temblores o convulsiones por corte de sustancia. Requiere desintoxicación asistida.'
        })

    if sintomas_respiratorios == 1:
        alertas.append({
            'nivel': 'warning',
            'titulo': 'Sintomático respiratorio (Sospecha TBC)',
            'detalle': 'Tos recurrente superior a 15 días. Requiere baciloscopia y aislamiento preventivo.'
        })

    # 3. Cálculo de Índices Específicos por Dimensión (0.0 a 1.0)
    # Médica
    score_med = (heridas_graves * 0.45) + (dolor_movilidad * 0.035) + (sintomas_respiratorios * 0.20) + (nutri_num * 0.10)
    score_med = min(1.0, max(0.05, score_med))
    
    # Psiquiátrica
    score_psiq = (alucinaciones_delirios * 0.45) + (riesgo_suicida_agresividad * 0.15) + (abstinencia_severa * 0.25) + (frecuencia_num * 0.08) + (antecedente_psiquiatrico * 0.12)
    score_psiq = min(1.0, max(0.02, score_psiq))
    
    # Psicológica
    score_psic = (nivel_depresion * 0.12) + (max(0, 4 - adherencia_normas) * 0.08)
    if etapa_cambio in [1, 2]: # Resistencia o duda emocional
        score_psic += 0.25
    elif etapa_cambio in [3, 4]: # Deseo activo de cambio que requiere terapia
        score_psic += 0.20
    score_psic = min(1.0, max(0.10, score_psic))
    
    # Familiar
    score_fam = 0.05
    if deseo_revinculacion == 1:
        score_fam += 0.35
    if familiares_disponibles == 1:
        score_fam += 0.40
    if contacto_num > 0:
        score_fam += (contacto_num * 0.10)
    if violencia_familiar == 1:
        score_fam -= 0.30 # Penalización si hubo violencia doméstica
    score_fam = min(1.0, max(0.02, score_fam))
    
    # Laboral
    score_lab = 0.05
    if disposicion_trabajo == 1:
        score_lab += 0.35
    if sabe_leer == 1:
        score_lab += 0.15
    score_lab += (edu_num * 0.10)
    if etapa_cambio >= 3:
        score_lab += 0.15
    # Si la persona está en emergencia médica o psiquiátrica aguda, la aptitud laboral inmediata disminuye
    if score_med > 0.6 or score_psiq > 0.6:
        score_lab *= 0.4
    score_lab = min(1.0, max(0.02, score_lab))

    domain_scores = {
        'medica': score_med,
        'psiquiatrica': score_psiq,
        'psicologica': score_psic,
        'familiar': score_fam,
        'laboral': score_lab
    }

    # 4. Inferencia con el Modelo Random Forest
    model_path = os.path.join(os.path.dirname(__file__), 'modelo_rutas.joblib')
    feature_path = os.path.join(os.path.dirname(__file__), 'feature_cols.joblib')
    ml_probs = {}
    modelo_cargado = False
    
    if os.path.exists(model_path) and os.path.exists(feature_path):
        try:
            import joblib
            clf = joblib.load(model_path)
            feature_cols = joblib.load(feature_path)
            
            x_input = [
                heridas_graves, dolor_movilidad, sintomas_respiratorios, nutri_num,
                alucinaciones_delirios, riesgo_suicida_agresividad, frecuencia_num,
                abstinencia_severa, antecedente_psiquiatrico,
                etapa_cambio, nivel_depresion, adherencia_normas,
                contacto_num, deseo_revinculacion, violencia_familiar, familiares_disponibles,
                edu_num, sabe_leer, disposicion_trabajo
            ]
            
            X_df = pd.DataFrame([x_input], columns=feature_cols)
            prob_arr = clf.predict_proba(X_df)[0]
            for cls_name, prob in zip(clf.classes_, prob_arr):
                ml_probs[cls_name] = float(prob)
            modelo_cargado = True
        except Exception:
            pass

    # 5. Puntuación Final Combinada (IA Random Forest + Triage Multidimensional)
    final_scores = {}
    for r in RUTAS_MAP.keys():
        p_ml = ml_probs.get(r, 0.20)
        p_dom = domain_scores.get(r, 0.20)
        if modelo_cargado:
            # 50% modelo predictivo + 50% vector de necesidad clínica/social
            final_scores[r] = round((p_ml * 0.50) + (p_dom * 0.50), 4)
        else:
            final_scores[r] = round(p_dom, 4)

    # Si hay regla crítica, forzamos esa ruta como prioritaria
    if regla_critica_ruta:
        final_scores[regla_critica_ruta] = max(final_scores[regla_critica_ruta], 0.95)

    # 6. Ordenamiento Dinámico de las 4 Rutas de Intervención
    # REGLA FUNDAMENTAL:
    # Las primeras 4 rutas ('medica', 'psiquiatrica', 'psicologica', 'familiar')
    # cambian dinámicamente de orden (de 1.° a 4.°) según la urgencia de la encuesta.
    # La ruta 'laboral' SIEMPRE es la última (5.°) como fase final de inserción social.
    
    rutas_dinamicas = ['medica', 'psiquiatrica', 'psicologica', 'familiar']
    rutas_dinamicas.sort(key=lambda r: final_scores[r], reverse=True)
    
    # Si hay una alerta crítica médica o psiquiátrica, se antepone de 1.ª
    if regla_critica_ruta and rutas_dinamicas[0] != regla_critica_ruta:
        rutas_dinamicas.remove(regla_critica_ruta)
        rutas_dinamicas.insert(0, regla_critica_ruta)

    # La ruta laboral siempre se anexa al final como 5.° paso
    orden_final = rutas_dinamicas + ['laboral']
    
    ruta_sugerida = orden_final[0]
    confianza = float(round(final_scores[ruta_sugerida], 2))

    # 7. Factores Explicativos
    factores = {r: [] for r in RUTAS_MAP.keys()}
    if heridas_graves: factores['medica'].append('Heridas o infecciones visibles')
    if dolor_movilidad > 5: factores['medica'].append(f'Dolor severo ({dolor_movilidad}/10)')
    if sintomas_respiratorios: factores['medica'].append('Tos crónica (>15 días)')
    if nutri_num == 2: factores['medica'].append('Desnutrición evidente')
    if not factores['medica']: factores['medica'].append('Chequeo general preventivo')

    if alucinaciones_delirios: factores['psiquiatrica'].append('Alucinaciones o desconexión')
    if riesgo_suicida_agresividad > 0: factores['psiquiatrica'].append('Riesgo de agresividad/autolesión')
    if frecuencia_num >= 2: factores['psiquiatrica'].append(f'Consumo activo de {sustancia_principal}')
    if abstinencia_severa: factores['psiquiatrica'].append('Crisis de abstinencia')
    if not factores['psiquiatrica']: factores['psiquiatrica'].append('Sin patología psiquiátrica aguda')

    if nivel_depresion >= 3: factores['psicologica'].append(f'Nivel de depresión/duelo ({nivel_depresion}/5)')
    if etapa_cambio >= 3: factores['psicologica'].append('Alta receptividad y motivación al cambio')
    if etapa_cambio == 1: factores['psicologica'].append('Resistencia al proceso (intervención motivacional)')
    if not factores['psicologica']: factores['psicologica'].append('Acompañamiento emocional regular')

    if familiares_disponibles and deseo_revinculacion:
        factores['familiar'].append('Familiares identificados dispuestos a recibirlo')
    elif deseo_revinculacion:
        factores['familiar'].append('Deseo explícito de revinculación familiar')
    elif violencia_familiar:
        factores['familiar'].append('Antecedente de violencia intrafamiliar')
    else:
        factores['familiar'].append('Sin red familiar activa identificada')

    if disposicion_trabajo and edu_num >= 2:
        factores['laboral'].append(f'Buena escolaridad ({nivel_educativo}) y disposición laboral')
    elif disposicion_trabajo:
        factores['laboral'].append('Interés en talleres de capacitación y empleo')
    if data.get('oficios_experiencia'):
        factores['laboral'].append(f'Habilidad previa en: {data.get("oficios_experiencia")}')

    resultado = {
        'ruta_sugerida': ruta_sugerida,
        'nombre_ruta': RUTAS_MAP.get(ruta_sugerida, ruta_sugerida),
        'origen': 'regla_critica' if regla_critica_ruta else 'modelo_ia',
        'confianza': confianza,
        'orden': orden_final,
        'nombres_orden': [RUTAS_MAP.get(r, r) for r in orden_final],
        'probabilidades': final_scores,
        'alertas': alertas,
        'factores': factores,
        'modelo_version': 'v2.0-rf-dinamico'
    }
    
    return resultado

if __name__ == '__main__':
    try:
        if len(sys.argv) > 1:
            input_text = sys.argv[1].strip()
        else:
            input_text = sys.stdin.read().strip()
            
        if input_text.startswith('base64:'):
            input_text = base64.b64decode(input_text[7:]).decode('utf-8')
            
        data = json.loads(input_text)
        res = run_inference(data)
        print(json.dumps(res, ensure_ascii=False))
    except Exception as e:
        err_res = {
            'error': str(e),
            'ruta_sugerida': 'medica',
            'orden': ['medica', 'psiquiatrica', 'psicologica', 'familiar', 'laboral'],
            'probabilidades': {'medica': 0.8, 'psiquiatrica': 0.6, 'psicologica': 0.5, 'familiar': 0.3, 'laboral': 0.1},
            'alertas': [],
            'factores': {}
        }
        print(json.dumps(err_res, ensure_ascii=False))
