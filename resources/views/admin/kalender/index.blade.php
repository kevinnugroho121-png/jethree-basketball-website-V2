<x-app-layout>
    {{-- LIBRARY --}}
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        #calendar {
            font-family: 'Inter', sans-serif;
            max-width: 100%;
            margin: 0 auto;
        }

        /* Toolbar FullCalendar yang ringkas & sejajar */
        #calendar .fc-header-toolbar {
            margin-bottom: 0.75rem !important;
            gap: 0.5rem;
            flex-wrap: wrap;
        }
        #calendar .fc-toolbar-title {
            font-size: 1rem !important;
            font-weight: 800 !important;
            color: #1f2937;
            text-transform: capitalize;
        }
        #calendar .fc-button {
            background-color: #ffffff !important;
            border: 1px solid #d1d5db !important;
            color: #374151 !important;
            font-size: 0.75rem !important;
            font-weight: 600 !important;
            padding: 0.35rem 0.7rem !important;
            border-radius: 0.5rem !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04) !important;
            text-transform: capitalize !important;
            transition: all 0.15s ease;
        }
        #calendar .fc-button:hover {
            background-color: #f3f4f6 !important;
            border-color: #9ca3af !important;
        }
        #calendar .fc-button-active {
            background-color: #16a34a !important;
            border-color: #16a34a !important;
            color: #ffffff !important;
        }
        #calendar .fc-today-button {
            background-color: #f0fdf4 !important;
            border-color: #86efac !important;
            color: #15803d !important;
        }

        /* Header Hari & Header Bulan Hijau seragam dengan tabel lain */
        #calendar .fc-col-header-cell {
            background-color: #16a34a;
            color: #ffffff;
            font-size: 0.75rem;
            padding: 6px 0;
            font-weight: 600;
            border-color: #15803d !important;
        }
        #calendar .fc-multimonth-title {
            background-color: #16a34a;
            color: #ffffff;
            padding: 5px 0;
            font-size: 0.8rem !important;
            font-weight: 700 !important;
            text-transform: uppercase;
            border-radius: 6px 6px 0 0;
        }

        #calendar .fc-theme-standard td,
        #calendar .fc-theme-standard th {
            border-color: #e5e7eb !important;
        }
        #calendar .fc-daygrid-day-number {
            font-size: 0.75rem;
            font-weight: 600;
            color: #374151;
            padding: 4px 6px;
        }
        #calendar .fc-daygrid-day-frame {
            min-height: 74px;
        }
        #calendar .fc-multimonth .fc-daygrid-day-frame {
            min-height: 46px;
        }

        /* Warna Background Event & Hover */
        #calendar .fc-bg-event {
            opacity: 0.85 !important;
        }
        #calendar .fc-daygrid-day:hover {
            background-color: #fef9c3 !important;
            cursor: pointer;
            transition: background-color 0.12s ease;
        }
        #calendar .fc-daygrid-day:hover .fc-bg-event {
            opacity: 0 !important;
        }

        /* Hari Ini (Hijau lembut) */
        #calendar .fc-day-today {
            background-color: #dcfce7 !important;
        }
        #calendar .fc-day-today .fc-daygrid-day-number {
            color: #15803d;
            font-weight: 800;
        }
        #calendar .fc-day-today .fc-bg-event {
            opacity: 0 !important;
        }

        #calendar .fc-event {
            border: none;
            cursor: pointer;
            margin: 1px 2px !important;
            border-radius: 4px;
        }
        #calendar .fc-daygrid-more-link {
            font-size: 0.7rem;
            font-weight: 700;
            color: #1d4ed8;
            padding: 0 4px;
        }
    </style>

    <div class="py-0 w-full">
        <div class="bg-white shadow-md rounded-xl overflow-hidden border border-gray-100">

            {{-- TOOLBAR ATAS RINGKAS & SEJAJAR --}}
            <div class="px-3 py-2.5 border-b border-gray-100 bg-gray-50 flex flex-wrap lg:flex-nowrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="text-sm font-bold text-gray-800 whitespace-nowrap">📅 Kalender Latihan</span>
                    <div class="hidden sm:flex items-center gap-3 text-xs font-semibold text-gray-600 border-l border-gray-200 pl-3">
                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap">
                            <span class="w-3.5 h-3.5 rounded bg-[#dcfce7] border border-green-300"></span> Hari Ini
                        </span>
                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap">
                            <span class="w-3.5 h-3.5 rounded bg-[#dbeafe] border border-blue-300"></span> Ada Latihan
                        </span>
                        <span class="hidden xl:inline text-[11px] text-gray-400 font-normal">
                            (Klik tanggal biru untuk detail / tambah jadwal)
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('jadwal.create') }}" class="h-9 inline-flex items-center gap-1.5 px-3.5 bg-blue-600 hover:bg-blue-700 rounded-lg text-xs font-semibold text-white tracking-wide shadow-sm transition whitespace-nowrap">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                            TAMBAH JADWAL
                        </a>
                    @endif
                </div>
            </div>

            {{-- AREA KALENDER --}}
            <div class="p-3 sm:p-4 bg-white">
                <div id='calendar'></div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            const userRole = "{{ Auth::user()->role }}";

            if (calendarEl) {
                var calendar = new FullCalendar.Calendar(calendarEl, {
                    initialView: 'dayGridMonth',
                    multiMonthMaxColumns: 4,
                    showNonCurrentDates: false,
                    locale: 'id',
                    firstDay: 1,
                    height: 'auto',
                    dayMaxEvents: 3,

                    headerToolbar: {
                        left: 'prev,next today',
                        center: 'title',
                        right: 'dayGridMonth,multiMonthYear,listMonth'
                    },
                    buttonText: {
                        today: 'Hari Ini',
                        dayGridMonth: 'Bulanan',
                        multiMonthYear: 'Tahunan',
                        listMonth: 'Agenda'
                    },

                    events: {
                        url: "{{ route('kalender.events') }}",
                        extraParams: { custom_param: 'nocache_' + new Date().getTime() }
                    },

                    // --- LOGIKA KLIK TANGGAL ---
                    dateClick: function(info) {
                        if (userRole === 'admin') {
                            window.location.href = "{{ route('jadwal.create') }}" + "?date=" + info.dateStr;
                        }
                    },

                    // --- LOGIKA KLIK EVENT ---
                    eventClick: function(info) {
                        if (info.event.display === 'background') return;

                        const props = info.event.extendedProps;

                        if (userRole === 'admin') {
                            window.location.href = props.edit_url;
                        } else {
                            Swal.fire({
                                title: `<span class="text-green-800">${info.event.title}</span>`,
                                html: `
                                    <div class="text-left text-sm space-y-2 mt-4">
                                        <div class="grid grid-cols-3 gap-2">
                                            <span class="font-bold text-gray-500">Waktu:</span>
                                            <span class="col-span-2 font-medium">${props.jam_text}</span>
                                            <span class="font-bold text-gray-500">Lokasi:</span>
                                            <span class="col-span-2 font-medium">${props.lokasi}</span>
                                            <span class="font-bold text-gray-500">Coach:</span>
                                            <span class="col-span-2 font-medium">${props.pelatih}</span>
                                        </div>
                                        <div class="mt-4 p-3 bg-gray-50 rounded-lg border border-gray-200 text-gray-700">
                                            <strong class="block mb-1 text-xs uppercase text-gray-400">Materi Latihan:</strong>
                                            <p>${props.materi}</p>
                                        </div>
                                    </div>
                                `,
                                confirmButtonText: 'Tutup',
                                confirmButtonColor: '#166534'
                            });
                        }
                    },

                    // --- KUSTOMISASI TAMPILAN EVENT ---
                    eventContent: function(arg) {
                        if (arg.event.display === 'background') return;

                        if (arg.view.type === 'listMonth') {
                            const props = arg.event.extendedProps;
                            return {
                                html: `
                                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs sm:text-sm">
                                        <span class="font-bold text-gray-800">${arg.event.title}</span>
                                        <span class="text-xs text-gray-500">${props.jam_text || ''} · ${props.lokasi || ''} · ${props.pelatih || ''}</span>
                                    </div>
                                `
                            };
                        }

                        return {
                            html: `
                                <div class="fc-event-main-frame flex items-center w-full px-1.5 py-0.5">
                                    <div class="text-[10px] font-semibold text-white overflow-hidden text-ellipsis whitespace-nowrap">
                                        ${arg.event.title}
                                    </div>
                                </div>
                            `
                        };
                    },

                    eventDidMount: function(info) {
                        if (info.event.display !== 'background') {
                            info.el.style.backgroundColor = info.event.backgroundColor;
                            info.el.style.borderRadius = '4px';
                            const props = info.event.extendedProps;
                            info.el.title = `${info.event.title}${props.jam_text ? ' | ' + props.jam_text : ''}${props.pelatih ? ' | ' + props.pelatih : ''}`;
                        }
                    }
                });

                calendar.render();
            }
        });
    </script>
</x-app-layout>