<x-app-layout>
  <x-slot name="header">
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
          Welcome {{ Auth::user()->name }}!
      </h2>
  </x-slot>

  <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
          <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
              <div class="p-6 text-gray-900">                

                @if(Auth::user()->role === 'admin')
                <div class="flex items-center justify-between mb-6">
                  <div class="flex items-center">
                    <input type="text" id="search_id" placeholder="Search..." 
                      class="text-[13px] bg-white border border-gray-200 rounded-base px-3 py-1.5 shadow focus:outline-none focus:ring-0 focus:border-gray-200 focus:shadow-md focus:bg-gray-50 transition duration-200 w-64 placeholder-gray-400">                
                    <x-primary-button type="button" id="clear_search" class="ml-2 px-3 py-1.5 text-[11px] tracking-wider uppercase">CLEAR</x-primary-button>
                  </div>                  
                  
                  <form action="{{route('add')}}" method="get">
                    <x-primary-button class="px-3 py-1.5 text-[11px] tracking-wider uppercase">Register Employee</x-primary-button>
                  </form>
                </div>                  
                
                @else
                <p class="mb-4">Here is your employee record.</p>
                @endif
           
                <div class="overflow-hidden rounded-base border border-gray-200">
                  <div class="relative overflow-x-auto" id="proximity_container">
                    <!-- Animated row highlight -->
                    <div id="hover_highlight" style="position:absolute;left:0;pointer-events:none;background:rgba(243,244,246,1);opacity:0;z-index:0;"></div>

                    <table id="employeeTable" class="w-full text-[13px] border-collapse" style="position:relative;z-index:1;">
                    <thead>
                      <tr class="bg-gray-50/50 text-gray-800 select-none border-b border-gray-200">
                        <th class="{{ Auth::user()->role === 'admin' ? 'sortable cursor-pointer hover:bg-gray-200/50 transition-colors' : '' }} whitespace-nowrap min-w-[80px] px-4 py-3 text-center font-semibold" data-type="numeric"><div class="inline-flex items-center justify-center">ID @if(Auth::user()->role === 'admin')<span class="sort-icon inline-block ml-1 text-gray-400"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" /></svg></span>@endif</div></th>
                        <th class="{{ Auth::user()->role === 'admin' ? 'sortable cursor-pointer hover:bg-gray-200/50 transition-colors' : '' }} whitespace-nowrap min-w-[120px] px-4 py-3 text-left font-semibold" data-type="string"><div class="inline-flex items-center">First Name @if(Auth::user()->role === 'admin')<span class="sort-icon inline-block ml-1 text-gray-400"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" /></svg></span>@endif</div></th>
                        <th class="{{ Auth::user()->role === 'admin' ? 'sortable cursor-pointer hover:bg-gray-200/50 transition-colors' : '' }} whitespace-nowrap min-w-[120px] px-4 py-3 text-left font-semibold" data-type="string"><div class="inline-flex items-center">Last Name @if(Auth::user()->role === 'admin')<span class="sort-icon inline-block ml-1 text-gray-400"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" /></svg></span>@endif</div></th>
                        <th class="whitespace-nowrap min-w-[220px] px-4 py-3 text-left font-semibold text-gray-800">Email</th>
                        <th class="whitespace-nowrap min-w-[160px] px-4 py-3 text-left font-semibold text-gray-800">Position</th>
                        <th class="whitespace-nowrap min-w-[160px] px-4 py-3 text-left font-semibold text-gray-800">Department</th>
                        <th class="whitespace-nowrap min-w-[140px] px-4 py-3 text-left font-semibold text-gray-800">Employment Type</th>
                        <th class="whitespace-nowrap min-w-[140px] px-4 py-3 text-left font-semibold text-gray-800">Contract Type</th>
                        <th class="whitespace-nowrap min-w-[100px] px-4 py-3 text-left font-semibold text-gray-800">Status</th>
                        <th class="{{ Auth::user()->role === 'admin' ? 'sortable cursor-pointer hover:bg-gray-200/50 transition-colors' : '' }} whitespace-nowrap min-w-[140px] px-4 py-3 text-left font-semibold" data-type="date"><div class="inline-flex items-center">Date of Birth @if(Auth::user()->role === 'admin')<span class="sort-icon inline-block ml-1 text-gray-400"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" /></svg></span>@endif</div></th>
                        <th class="{{ Auth::user()->role === 'admin' ? 'sortable cursor-pointer hover:bg-gray-200/50 transition-colors' : '' }} whitespace-nowrap min-w-[160px] px-4 py-3 text-left font-semibold" data-type="date"><div class="inline-flex items-center">Date of Employment @if(Auth::user()->role === 'admin')<span class="sort-icon inline-block ml-1 text-gray-400"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" /></svg></span>@endif</div></th>
                        <th class="{{ Auth::user()->role === 'admin' ? 'sortable cursor-pointer hover:bg-gray-200/50 transition-colors' : '' }} whitespace-nowrap min-w-[120px] px-4 py-3 text-left font-semibold" data-type="numeric"><div class="inline-flex items-center">Salary @if(Auth::user()->role === 'admin')<span class="sort-icon inline-block ml-1 text-gray-400"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" /></svg></span>@endif</div></th>
                        <th class="whitespace-nowrap min-w-[150px] px-4 py-3 text-left font-semibold text-gray-800">Phone</th>
                        @if(Auth::user()->role === 'admin')
                        <th class="whitespace-nowrap min-w-[100px] px-4 py-3 text-center font-semibold text-gray-800">Actions</th>
                        @endif
                      </tr>
                    </thead>
                    <tbody>
                      @if(Auth::user()->role === 'admin' && isset($employees))
                      @foreach($employees as $employee)
                      <tr onclick="window.location='{{ route('employee.edit', $employee->id) }}'" class="group/row cursor-pointer border-b border-gray-100 transition-colors duration-100">
                          <td class="px-4 py-3 whitespace-nowrap text-center text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->id }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->first_name }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->last_name }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->email }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->position }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->department->name }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->employment_type }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->contract_type }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->status }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->date_of_birth }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->date_of_employment }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">${{ number_format((float)$employee->salary, 2) }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->phone }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-center">
                            <form action="{{ route('employee.destroy', $employee->id) }}" method="post" id="delete-form-{{ $employee->id }}" class="inline-block">
                              @csrf
                              @method('DELETE')
                              <button type="button" onclick="confirmDelete(event, {{ $employee->id }})" class="text-gray-400 hover:text-gray-950 transition-colors focus:outline-none rounded-base p-1" title="Delete" aria-label="Delete">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mx-auto">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                </svg>
                              </button>
                            </form>
                          </td>
                        </tr>
                        @endforeach

                        @elseif(Auth::user()->role === 'admin' && isset($employee)) <!-- Handle a single employee -->
                        <tr onclick="window.location='{{ route('employee.edit', $employee->id) }}'" class="group/row cursor-pointer border-b border-gray-100 transition-colors duration-100">
                          <td class="px-4 py-3 whitespace-nowrap text-center text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->id }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->first_name }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->last_name }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->email }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->position }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->department->name }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->employment_type }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->contract_type }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->status }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->date_of_birth }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->date_of_employment }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">${{ number_format((float)$employee->salary, 2) }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->phone }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-center">
                            <form action="{{ route('employee.destroy', $employee->id) }}" method="post" id="delete-form-{{ $employee->id }}" class="inline-block">
                              @csrf
                              @method('DELETE')
                              <button type="button" onclick="confirmDelete(event, {{ $employee->id }})" class="text-gray-400 hover:text-gray-950 transition-colors focus:outline-none rounded-base p-1" title="Delete" aria-label="Delete">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4 mx-auto">
                                  <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                </svg>
                              </button>
                            </form>
                          </td>
                        </tr>

                      @elseif(Auth::user()->role === 'employee' && isset($employee))
                      <tr class="group/row border-b border-gray-100 transition-colors duration-100">
                          <td class="px-4 py-3 whitespace-nowrap text-center text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->id }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->first_name }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->last_name }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->email }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->position }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->department->name }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->employment_type }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->contract_type }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->status }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->date_of_birth }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->date_of_employment }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">${{ number_format((float)$employee->salary, 2) }}</td>
                          <td class="px-4 py-3 whitespace-nowrap text-gray-600 group-hover/row:text-gray-900 transition-colors">{{ $employee->phone }}</td>
                      </tr>
                      @endif
                    </tbody>
                  </table>
                </div>                
              </div>                  
            </div>
          </div>
        </div>
        
        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('proximity_container');
            const highlight = document.getElementById('hover_highlight');
            const table = document.getElementById('employeeTable');
            if (!table || !highlight || !container) return;

            const tbody = table.querySelector('tbody');
            if (!tbody) return;

            // ── Animated proximity highlight ──────────────────────────────
            let activeRow = null;
            let entered = false; // tracks if mouse is inside tbody
            let rafId = null;

            // Positions highlight over a row with CSS transitions.
            // First entry: snap position instantly, then fade in.
            // Row change: slide position (top/height transition), keep opacity.
            // Leave: fade out.
            function moveHighlight(row) {
                const containerRect = container.getBoundingClientRect();
                const rowRect = row.getBoundingClientRect();
                const top = rowRect.top - containerRect.top + container.scrollTop;
                const height = rowRect.height;

                // Always match the full table width (not just visible container width)
                highlight.style.width = table.offsetWidth + 'px';

                if (!entered) {
                    // First entry: go to position instantly, then fade in
                    highlight.style.transition = 'none';
                    highlight.style.top = top + 'px';
                    highlight.style.height = height + 'px';
                    // Force reflow so the 'none' transition is applied before we turn it back on
                    highlight.offsetHeight;
                    highlight.style.transition = 'opacity 80ms ease-out';
                    highlight.style.opacity = '1';
                    entered = true;
                } else {
                    // Already visible: slide smoothly to new row
                    highlight.style.transition = 'top 80ms ease-out, height 80ms ease-out, opacity 80ms ease-out';
                    highlight.style.top = top + 'px';
                    highlight.style.height = height + 'px';
                    highlight.style.opacity = '1';
                }
            }

            function hideHighlight() {
                highlight.style.transition = 'opacity 60ms ease-out';
                highlight.style.opacity = '0';
                entered = false;
                activeRow = null;
            }

            function findClosestRow(clientY) {
                const rows = Array.from(tbody.querySelectorAll('tr')).filter(r => r.style.display !== 'none');
                let closest = null;
                let minDist = Infinity;
                rows.forEach(row => {
                    const rect = row.getBoundingClientRect();
                    const dist = Math.abs(clientY - (rect.top + rect.height / 2));
                    if (dist < minDist) { minDist = dist; closest = row; }
                });
                return closest;
            }

            tbody.addEventListener('mousemove', (e) => {
                if (rafId) cancelAnimationFrame(rafId);
                rafId = requestAnimationFrame(() => {
                    rafId = null;
                    const closest = findClosestRow(e.clientY);
                    if (!closest) return;
                    if (closest !== activeRow) {
                        activeRow = closest;
                        moveHighlight(activeRow);
                    }
                });
            });

            tbody.addEventListener('mouseleave', () => {
                if (rafId) { cancelAnimationFrame(rafId); rafId = null; }
                hideHighlight();
            });

            // Keep highlight aligned when container scrolls horizontally
            container.addEventListener('scroll', () => {
                if (activeRow) moveHighlight(activeRow);
            });


            const searchInput = document.getElementById('search_id');
            const clearButton = document.getElementById('clear_search');

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    const rows = tbody.querySelectorAll('tr');

                    rows.forEach(row => {
                        const textContent = row.textContent.toLowerCase();
                        if (textContent.includes(searchTerm)) {
                            row.style.display = '';
                        } else {
                            row.style.display = 'none';
                        }
                    });
                });
            }

            if (clearButton && searchInput) {
                clearButton.addEventListener('click', function() {
                    searchInput.value = '';
                    searchInput.dispatchEvent(new Event('input'));
                });
            }

            const headers = table.querySelectorAll('th.sortable');
            
            // Load saved sort state
            const savedSortColumn = localStorage.getItem('employeeSortColumn') || '0'; // default ID column index
            const savedSortDir = localStorage.getItem('employeeSortDir') || 'asc'; // default asc
            
            headers.forEach(header => {
                header.addEventListener('click', () => {
                    const type = header.dataset.type;
                    const colIndex = header.cellIndex;
                    let currentDir = header.dataset.sortDir || 'desc';
                    let newDir = currentDir === 'asc' ? 'desc' : 'asc';
                    
                    // Reset all other headers
                    headers.forEach(h => {
                        h.dataset.sortDir = '';
                        updateSortIcon(h, '');
                    });

                    // Set new sort direction
                    header.dataset.sortDir = newDir;
                    updateSortIcon(header, newDir);
                    
                    // Save to localStorage
                    localStorage.setItem('employeeSortColumn', colIndex);
                    localStorage.setItem('employeeSortDir', newDir);

                    sortTable(tbody, colIndex, type, newDir);
                });
            });

            // Perform initial sort based on default/saved value
            const initialHeader = Array.from(headers).find(h => h.cellIndex == savedSortColumn) || headers[0];
            const initialColIndex = initialHeader ? initialHeader.cellIndex : 0;
            
            if (initialHeader) {
                initialHeader.dataset.sortDir = savedSortDir;
                updateSortIcon(initialHeader, savedSortDir);
                sortTable(tbody, initialColIndex, initialHeader.dataset.type, savedSortDir);
            }
            
            function updateSortIcon(header, dir) {
                const iconSpan = header.querySelector('.sort-icon');
                if (!iconSpan) return;
                
                const defaultIcon = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" /></svg>`;
                const ascIcon = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 13.875L12 10.125 15.75 13.875" /></svg>`;
                const descIcon = `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 10.125L12 13.875 15.75 10.125" /></svg>`;

                if (dir === 'asc') {
                    iconSpan.innerHTML = ascIcon;
                    iconSpan.classList.add('text-blue-600');
                    iconSpan.classList.remove('text-gray-400');
                } else if (dir === 'desc') {
                    iconSpan.innerHTML = descIcon;
                    iconSpan.classList.add('text-blue-600');
                    iconSpan.classList.remove('text-gray-400');
                } else {
                    iconSpan.innerHTML = defaultIcon;
                    iconSpan.classList.add('text-gray-400');
                    iconSpan.classList.remove('text-blue-600');
                }
            }

            function sortTable(tbody, columnIndex, type, direction) {
                const rows = Array.from(tbody.querySelectorAll('tr'));
                if(rows.length <= 1) return;

                rows.sort((a, b) => {
                    let aVal = a.cells[columnIndex].innerText.trim();
                    let bVal = b.cells[columnIndex].innerText.trim();

                    if (type === 'numeric') {
                        aVal = parseFloat(aVal.replace(/[^0-9.-]+/g, "")) || 0;
                        bVal = parseFloat(bVal.replace(/[^0-9.-]+/g, "")) || 0;
                        return direction === 'asc' ? aVal - bVal : bVal - aVal;
                    } else if (type === 'date') {
                        aVal = new Date(aVal).getTime() || 0;
                        bVal = new Date(bVal).getTime() || 0;
                        return direction === 'asc' ? aVal - bVal : bVal - aVal;
                    } else {
                        return direction === 'asc' 
                            ? aVal.localeCompare(bVal) 
                            : bVal.localeCompare(aVal);
                    }
                });

                rows.forEach(row => tbody.appendChild(row));
            }
        });

        function confirmDelete(e, employeeId) {
          e.preventDefault();
          e.stopPropagation(); // Prevent the click event from propagating to the row

          if (confirm('Are you sure you want to delete this employee?')) {
            document.getElementById('delete-form-' + employeeId).submit();
          }
        }
        </script>
</x-app-layout>

