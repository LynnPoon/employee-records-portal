<x-app-layout>
 <x-slot name="header">
  <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Register Employee
  </h2>
</x-slot>

<div class="py-12">
  <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white shadow-sm sm:rounded-lg overflow-y-auto custom-scrollbar max-h-[90vh]">
          <div class="p-6 pb-44 text-gray-900">

                <form action="{{ route('employee.store') }}" method="post" class="row g-3 mb-4">
                  @csrf
                  @include('employee_form', ['departments' => $departments])
                </form>
              
            </div>
          </div>
        </div>
      </div>
</x-app-layout>