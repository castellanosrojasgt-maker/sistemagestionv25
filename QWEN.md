## Qwen Added Memories
- Proyecto sistemagestionv26: Sistema de gestión de entrevistas poligráficas. Se está implementando un sistema de plantillas "no-code".
Arquitectura acordada:
1. Base de datos: Columnas separadas en `datos_entrevistas` para cada área (datos_personales, familiares, academicos, experiencia_laboral, deudas, etc.) en lugar de un JSON único.
2. Nuevas tablas: `plantillas`, `areas_plantilla`, `campos_plantilla`, `opciones_campo`.
3. Auto-save: Independiente por cada área para evitar pérdida de datos y mejorar rendimiento.
4. Campos repetibles (familiares, deudas, experiencia): Se almacenan como arrays JSON en su columna correspondiente.
5. Próximo paso: Implementar Fase 1 (Migraciones y Modelos) cuando se reanude.
Ubicación: c:\laragon\www\sistemagestionv26
