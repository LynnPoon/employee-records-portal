<x-app-layout>
  <x-slot name="header">
   <h2 class="font-semibold text-xl text-gray-800 leading-tight">
       Employee Record
   </h2>
 </x-slot>
 
 <div class="py-12">
   <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
       <div class="bg-white shadow-sm sm:rounded-lg overflow-y-auto custom-scrollbar max-h-[90vh] p-6 pb-44">
           <div class="text-gray-900">
 
                <form action="{{ route('employee.update', $employee->id)}}" method="post" class="row g-3 mb-4">
                   @csrf
                   @method('PUT')
                   @include('employee_form', ['departments' => $departments, 'employee' => $employee])
                 </form>
               </div>
               
             </div>
           </div>
         </div>
       </div>
 </x-app-layout>
