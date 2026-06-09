@props(['name', 'value' => '', 'label' => 'Select a Date', 'required' => false, 'max' => ''])

<div x-data="{
    show: false,
    selectedDate: '{{ $value }}',
    viewMonth: '',
    viewYear: '',
    monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
    daysOfWeek: ['Su', 'Mo', 'Tu', 'We', 'Th', 'Fr', 'Sa'],
    calendarGrid: [],
    maxDate: @js($max),
    showMonthYearSelector: false,
    years: [],

    init() {
        let date = this.selectedDate ? new Date(this.selectedDate) : new Date();
        this.viewMonth = date.getMonth();
        this.viewYear = date.getFullYear();
        this.generateYears();
        this.refreshCalendar();

        this.$watch('show', value => {
            if (value) {
                this.showMonthYearSelector = false; // Reset to calendar view when opening
                this.$nextTick(() => {
                    this.$refs.calendar.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                });
            }
        });

        this.$watch('showMonthYearSelector', value => {
            if (value) {
                this.generateYears();
                this.$nextTick(() => {
                    if (this.$refs.yearsList) {
                        const activeYear = this.$refs.yearsList.querySelector('.bg-gray-900');
                        if (activeYear) activeYear.scrollIntoView({ behavior: 'instant', block: 'center' });
                    }
                    if (this.$refs.monthsList) {
                        const activeMonth = this.$refs.monthsList.querySelector('.bg-gray-900');
                        if (activeMonth) activeMonth.scrollIntoView({ behavior: 'instant', block: 'center' });
                    }
                });
            }
        });
    },

    generateYears() {
        let centerYear = this.viewYear || new Date().getFullYear();
        let startYear = centerYear - 100;
        let endYear = centerYear + 50;
        
        if (this.maxDate) {
            let max;
            if (this.maxDate === 'today') {
                max = new Date();
            } else {
                max = new Date(this.maxDate);
            }
            if (max.getFullYear() < endYear) {
                endYear = max.getFullYear();
            }
        }

        let y = [];
        for (let i = startYear; i <= endYear; i++) {
            y.push(i);
        }
        this.years = y; 
    },

    selectMonth(index) {
        this.viewMonth = index;
        this.refreshCalendar();
    },

    selectYear(year) {
        this.viewYear = year;
        this.refreshCalendar();
    },

    refreshCalendar() {
        const firstDayOfMonth = new Date(this.viewYear, this.viewMonth, 1).getDay();
        const daysInMonth = new Date(this.viewYear, this.viewMonth + 1, 0).getDate();
        const daysInPrevMonth = new Date(this.viewYear, this.viewMonth, 0).getDate();
        
        let grid = [];

        // Previous month's days
        for (let i = firstDayOfMonth - 1; i >= 0; i--) {
            grid.push({
                day: daysInPrevMonth - i,
                month: this.viewMonth === 0 ? 11 : this.viewMonth - 1,
                year: this.viewMonth === 0 ? this.viewYear - 1 : this.viewYear,
                currentMonth: false
            });
        }

        // Current month's days
        for (let i = 1; i <= daysInMonth; i++) {
            grid.push({
                day: i,
                month: this.viewMonth,
                year: this.viewYear,
                currentMonth: true
            });
        }

        // Next month's days (filling up to 42 cells for 6 rows)
        const remainingCells = 42 - grid.length;
        for (let i = 1; i <= remainingCells; i++) {
            grid.push({
                day: i,
                month: this.viewMonth === 11 ? 0 : this.viewMonth + 1,
                year: this.viewMonth === 11 ? this.viewYear + 1 : this.viewYear,
                currentMonth: false
            });
        }

        this.calendarGrid = grid;
    },

    nextMonth() {
        if (this.viewMonth === 11) {
            this.viewMonth = 0;
            this.viewYear++;
        } else {
            this.viewMonth++;
        }
        this.refreshCalendar();
    },

    prevMonth() {
        if (this.viewMonth === 0) {
            this.viewMonth = 11;
            this.viewYear--;
        } else {
            this.viewMonth--;
        }
        this.refreshCalendar();
    },

    selectDate(dateObj) {
        if (this.isDisabled(dateObj)) return;
        let date = new Date(dateObj.year, dateObj.month, dateObj.day);
        this.selectedDate = date.getFullYear() + '-' + 
            String(date.getMonth() + 1).padStart(2, '0') + '-' + 
            String(date.getDate()).padStart(2, '0');
        this.show = false;
        // If they clicked an outside day, move to that month
        if (!dateObj.currentMonth) {
            this.viewMonth = dateObj.month;
            this.viewYear = dateObj.year;
            this.refreshCalendar();
        }
    },

    formatDisplayDate(dateStr) {
        if (!dateStr) return '';
        // Handle YYYY-MM-DD input correctly for all browsers
        const parts = dateStr.split('-');
        if (parts.length !== 3) return '';
        const date = new Date(parts[0], parts[1] - 1, parts[2]);
        return date.toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' });
    },

    isSelected(dateObj) {
        if (!this.selectedDate) return false;
        const parts = this.selectedDate.split('-');
        return parseInt(parts[0]) === dateObj.year && 
               parseInt(parts[1]) - 1 === dateObj.month && 
               parseInt(parts[2]) === dateObj.day;
    },

    isToday(dateObj) {
        let today = new Date();
        return today.getDate() === dateObj.day && 
               today.getMonth() === dateObj.month && 
               today.getFullYear() === dateObj.year;
    },

    isDisabled(dateObj) {
        if (!this.maxDate) return false;
        let d = new Date(dateObj.year, dateObj.month, dateObj.day);
        
        // Handle 'today' keyword or specific date string
        let max;
        if (this.maxDate === 'today') {
            max = new Date();
            max.setHours(23, 59, 59, 999); // Allow selecting today
        } else {
            max = new Date(this.maxDate);
            max.setHours(23, 59, 59, 999);
        }
        
        return d > max;
    }
}" class="relative w-full">
    
    <input type="hidden" name="{{ $name }}" :value="selectedDate" {{ $required ? 'required' : '' }}>
    
    <!-- Input Trigger -->
    <div class="relative">
        <input 
            type="text" 
            readonly 
            @click="show = !show"
            :value="formatDisplayDate(selectedDate)"
            placeholder="{{ $label }}"
            class="w-full bg-white rounded-base shadow border-none px-3 py-2 text-sm cursor-pointer focus:outline-none focus:ring-0 focus:shadow-md focus:bg-gray-50 transition duration-200 placeholder-gray-400"
            :class="{'bg-gray-50 shadow-md': show}"
        >
        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
            <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
            </svg>
        </div>
    </div>

    <!-- Calendar Popover -->
    <div 
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        @click.outside="show = false"
        x-ref="calendar"
        class="absolute z-50 mt-2 bg-white border border-gray-100 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.1)] p-4 min-w-[320px]"
        style="display: none;"
    >
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <button type="button" @click="prevMonth()" class="p-2 rounded-md hover:bg-gray-50 transition-colors duration-200 text-gray-400 hover:text-gray-900" :class="showMonthYearSelector ? 'invisible' : ''">
                <svg class="h-4 w-4 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" /></svg>
            </button>
            <div @click="showMonthYearSelector = !showMonthYearSelector" class="month-year-toggle flex items-center gap-1.5 text-[15px] font-semibold text-gray-900 tracking-tight cursor-pointer hover:bg-gray-100 px-2.5 py-1 rounded-md transition-colors">
                <span x-text="monthNames[viewMonth] + ' ' + viewYear"></span>
                <svg class="w-4 h-4 text-gray-400 transition-transform duration-200" :class="showMonthYearSelector ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7" /></svg>
            </div>
            <button type="button" @click="nextMonth()" class="p-2 rounded-md hover:bg-gray-50 transition-colors duration-200 text-gray-400 hover:text-gray-900" :class="showMonthYearSelector ? 'invisible' : ''">
                <svg class="h-4 w-4 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" /></svg>
            </button>
        </div>

        <!-- Month/Year Selector Overlay -->
        <div x-show="showMonthYearSelector" 
             style="display: none;" 
             @click.outside="if (!$event.target.closest('.month-year-toggle')) showMonthYearSelector = false"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="absolute top-[60px] left-1/2 -translate-x-1/2 z-20 flex gap-2 max-h-[280px] p-2 bg-white border border-gray-100 shadow-2xl rounded-2xl w-max focus:outline-none">
            
            <!-- Months -->
            <div class="overflow-y-auto custom-scrollbar w-36 flex flex-col gap-1.5 pr-1" x-ref="monthsList">
                <template x-for="(month, index) in monthNames" :key="index">
                    <button type="button" 
                        @click="selectMonth(index)"
                        class="w-full text-left px-4 py-2.5 rounded-xl text-[13px] transition-colors"
                        :class="viewMonth === index ? 'bg-gray-900 text-white font-medium shadow-sm' : 'text-gray-700 hover:bg-gray-100'"
                        x-text="month">
                    </button>
                </template>
            </div>
            
            <!-- Years -->
            <div class="overflow-y-auto custom-scrollbar w-28 flex flex-col gap-1.5 pr-1 border-l border-gray-100 pl-2" x-ref="yearsList">
                <template x-for="year in years" :key="year">
                    <button type="button" 
                        @click="selectYear(year); showMonthYearSelector = false"
                        class="w-full text-center px-4 py-2.5 rounded-xl text-[13px] transition-colors"
                        :class="viewYear === year ? 'bg-gray-900 text-white font-medium shadow-sm' : 'text-gray-700 hover:bg-gray-100'"
                        x-text="year">
                    </button>
                </template>
            </div>
        </div>

        <!-- Day Names -->
        <div class="grid grid-cols-7 mb-2 transition-all duration-300" :class="showMonthYearSelector ? 'opacity-30 blur-[1px] pointer-events-none' : ''">
            <template x-for="day in daysOfWeek" :key="day">
                <div class="text-center text-[13px] font-medium text-gray-500 py-2" x-text="day"></div>
            </template>
        </div>

        <!-- Days Grid -->
        <div class="grid grid-cols-7 gap-1.5 transition-all duration-300" :class="showMonthYearSelector ? 'opacity-30 blur-[1px] pointer-events-none' : ''">
            <template x-for="(dateObj, index) in calendarGrid" :key="index">
                <div class="flex items-center justify-center p-0.5">
                    <button 
                        type="button"
                        @click="selectDate(dateObj)"
                        :disabled="isDisabled(dateObj)"
                        class="h-9 w-9 rounded-md text-sm transition-all duration-150 flex items-center justify-center disable:cursor-not-allowed"
                        :class="{
                            'bg-gray-900 text-white font-medium shadow-sm hover:bg-gray-800': isSelected(dateObj),
                            'bg-gray-100 text-gray-900 font-medium': isToday(dateObj) && !isSelected(dateObj),
                            'text-gray-900 hover:bg-gray-100': dateObj.currentMonth && !isSelected(dateObj) && !isToday(dateObj) && !isDisabled(dateObj),
                            'text-gray-300': !dateObj.currentMonth && !isSelected(dateObj) || isDisabled(dateObj),
                            'cursor-not-allowed opacity-30': isDisabled(dateObj)
                        }"
                        x-text="dateObj.day"
                    ></button>
                </div>
            </template>
        </div>
    </div>
</div>
