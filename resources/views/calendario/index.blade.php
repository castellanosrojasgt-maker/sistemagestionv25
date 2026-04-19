<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Agenda Global de Citas') }}
            </h2>
            <div class="flex gap-2">
                <a href="{{ route('citas.index') }}" style="background-color: #D3D3D3; color: black; font-weight: bold; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9em;">
                    ← Listado
                </a>
                @if(in_array(strtoupper(Auth::user()->rol), ['ADMIN', 'AGENDADOR']))
                    <a href="{{ route('citas.create') }}" style="background-color: #4CAF50; color: white; font-weight: bold; padding: 8px 16px; border-radius: 6px; text-decoration: none; font-size: 0.9em;">
                        + Nueva Cita
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <!-- Leyenda -->
                <div class="mb-4 flex gap-4 text-sm text-gray-600">
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-blue-500"></span> Presencial</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-purple-500"></span> Virtual</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-orange-500"></span> Externo</div>
                    <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-green-500"></span> Completado</div>
                </div>

                <!-- Contenedor -->
                <div id='calendar'></div>
            </div>
        </div>
    </div>

    <!-- FullCalendar CDN -->
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
                },
                locale: 'es',
                firstDay: 1,
                height: 'auto',
                editable: false,
                
                // CONFIGURACIÓN CLAVE DE ZONA HORARIA
                timeZone: 'America/Guatemala', 
                slotMinTime: '06:00:00', 
                slotMaxTime: '21:00:00', 
                slotDuration: '00:30:00',
                
                events: "{{ route('calendario.events') }}",
                
                eventClick: function(info) {
                    if (info.event.url) {
                        window.location.href = info.event.url;
                        return false;
                    }
                },
                
                dateClick: function(info) {
                    window.location.href = "{{ route('citas.create') }}"; 
                },

                eventContent: function(arg) {
                    let eventProp = arg.event._def.extendedProps;
                    
                    // Usamos la horaTexto que enviamos desde Laravel
                    // Solo la mostramos si no es vista de mes completo
                    let timeText = '';
                    if (arg.view.type !== 'dayGridMonth' && eventProp.horaTexto) {
                         timeText = `<div class="text-[9px] font-normal mt-1">⏰ ${eventProp.horaTexto}</div>`;
                    }
                    
                    return {
                        html: `<div class="text-xs font-bold leading-tight">${arg.event.title}</div>
                               ${timeText}
                               <div class="text-[9px] opacity-90 uppercase mt-1">${eventProp.modalidad}</div>`
                    }
                }
            });

            calendar.render();
        });
    </script>
</x-app-layout>