-- =============================================
-- SCRIPT DE ACTUALIZACIÓN: visible_pre_entrevista
-- Propósito: Configurar visibilidad de preguntas para pre-entrevista web
-- =============================================

-- ==========================================
-- PASO 1: Verificar que la columna existe
-- ==========================================
-- Si la columna NO existe, primero ejecuta la migración:
-- php artisan migrate

-- Verificar estructura
DESCRIBE plantillas_narrativa;

-- ==========================================
-- PASO 2: Actualizar preguntas NO visibles para el candidato
-- ==========================================

-- 2.1 Preguntas de tipo 'RELEVANTES' (NUNCA deben verse en web)
UPDATE plantillas_narrativa 
SET visible_pre_entrevista = 0
WHERE plantilla_tipo = 'RELEVANTES';

-- 2.2 Preguntas médicas sobre últimas 24 horas, sueño, comida (validación del día)
UPDATE plantillas_narrativa 
SET visible_pre_entrevista = 0
WHERE plantilla_tipo = 'MEDICA' 
  AND (
      titulo_pregunta LIKE '%últimas 24 horas%'
      OR titulo_pregunta LIKE '%24 horas%'
      OR titulo_pregunta LIKE '%sueño%'
      OR titulo_pregunta LIKE '%durmió%'
      OR titulo_pregunta LIKE '%comida%'
      OR titulo_pregunta LIKE '%ayuno%'
      OR titulo_pregunta LIKE '%consumo%'
  );

-- 2.3 Preguntas de validación del día (estado físico, emocional)
UPDATE plantillas_narrativa 
SET visible_pre_entrevista = 0
WHERE plantilla_tipo IN ('VALIDACION_DIA', 'ESTADO_ACTUAL');

-- 2.4 Preguntas que mencionan explícitamente "en esta entrevista" o "hoy"
UPDATE plantillas_narrativa 
SET visible_pre_entrevista = 0
WHERE titulo_pregunta LIKE '%en esta entrevista%'
   OR titulo_pregunta LIKE '%hoy%'
   OR titulo_pregunta LIKE '%en este momento%'
   OR titulo_pregunta LIKE '%actualmente%';

-- ==========================================
-- PASO 3: Marcar el resto como visibles (por defecto)
-- ==========================================
UPDATE plantillas_narrativa 
SET visible_pre_entrevista = 1
WHERE plantilla_tipo NOT IN ('RELEVANTES', 'VALIDACION_DIA', 'ESTADO_ACTUAL', 'SOLO_ENTREVISTA')
  AND titulo_pregunta NOT LIKE '%últimas 24 horas%'
  AND titulo_pregunta NOT LIKE '%24 horas%'
  AND titulo_pregunta NOT LIKE '%sueño%'
  AND titulo_pregunta NOT LIKE '%comida%'
  AND titulo_pregunta NOT LIKE '%en esta entrevista%'
  AND titulo_pregunta NOT LIKE '%hoy%';

-- ==========================================
-- PASO 4: Verificación de cambios
-- ==========================================

-- Ver resumen por tipo
SELECT 
    plantilla_tipo,
    COUNT(*) as total_preguntas,
    SUM(CASE WHEN visible_pre_entrevista = 1 THEN 1 ELSE 0 END) as visibles_web,
    SUM(CASE WHEN visible_pre_entrevista = 0 THEN 1 ELSE 0 END) as solo_presencial
FROM plantillas_narrativa
GROUP BY plantilla_tipo
ORDER BY plantilla_tipo;

-- Ver preguntas NO visibles (solo presencial)
SELECT 
    id,
    titulo_pregunta,
    plantilla_tipo,
    visible_pre_entrevista
FROM plantillas_narrativa
WHERE visible_pre_entrevista = 0
ORDER BY plantilla_tipo, orden_impresion;

-- Ver preguntas visibles (web)
SELECT 
    id,
    titulo_pregunta,
    plantilla_tipo,
    visible_pre_entrevista
FROM plantillas_narrativa
WHERE visible_pre_entrevista = 1
ORDER BY plantilla_tipo, orden_impresion;

-- ==========================================
-- PASO 5: Ajustes manuales (OPCIONAL)
-- ==========================================
-- Usa este comando para ajustar preguntas específicas manualmente:

-- Ejemplo: Hacer visible una pregunta específica
-- UPDATE plantillas_narrativa SET visible_pre_entrevista = 1 WHERE id = [ID_DE_LA_PREGUNTA];

-- Ejemplo: Hacer NO visible una pregunta específica
-- UPDATE plantillas_narrativa SET visible_pre_entrevista = 0 WHERE id = [ID_DE_LA_PREGUNTA];

-- ==========================================
-- NOTAS IMPORTANTES:
-- ==========================================
-- 1. Las preguntas de tipo 'RELEVANTES' NUNCA deben ser visibles en web
-- 2. Las preguntas sobre consumo (últimas 24h) son SOLO para entrevista presencial
-- 3. El poligrafista puede editar cualquier pregunta durante la entrevista
-- 4. Los cambios en visible_pre_entrevista afectan inmediatamente la pre-entrevista web
