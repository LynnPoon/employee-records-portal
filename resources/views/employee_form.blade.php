<!-- Personal Information Section -->
<div class="mb-8">
  <h3 class="text-base font-semibold text-gray-900 tracking-tight mb-4 border-b border-gray-200 pb-2">Personal Information</h3>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- First Name -->
    <div>
      <label for="fname" class="block text-[13px] font-medium text-gray-500 mb-1.5">First Name:</label>
      <input type="text" id="fname" name="fname" value="{{ old('fname', $employee->first_name ?? '') }}" required
        class="w-full bg-white rounded-base shadow border-none focus:outline-none focus:ring-0 focus:shadow-md focus:bg-gray-50 transition duration-200 sm:text-sm placeholder-gray-400">
      @error('fname')
        <p class="text-red-500 font-medium text-[11px] mt-1">{{ $message }}</p>
      @enderror
    </div>
    
    <!-- Last Name -->
    <div>
      <label for="lname" class="block text-[13px] font-medium text-gray-500 mb-1.5">Last Name:</label>
      <input type="text" id="lname" name="lname" value="{{ old('lname', $employee->last_name ?? '') }}" required
        class="w-full bg-white rounded-base shadow border-none focus:outline-none focus:ring-0 focus:shadow-md focus:bg-gray-50 transition duration-200 sm:text-sm placeholder-gray-400">
      @error('lname')
        <p class="text-red-500 font-medium text-[11px] mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Email -->
    <div>
      <label for="email" class="block text-[13px] font-medium text-gray-500 mb-1.5">Email:</label>
      <input type="email" id="email" name="email" value="{{ old('email', $employee->email ?? '') }}" required
        class="w-full bg-white rounded-base shadow border-none focus:outline-none focus:ring-0 focus:shadow-md focus:bg-gray-50 transition duration-200 sm:text-sm placeholder-gray-400">
      @error('email')
        <p class="text-red-500 font-medium text-[11px] mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Date of Birth -->
    <div>
      <label for="date_of_birth" class="block text-[13px] font-medium text-gray-500 mb-1.5">Date of Birth:</label>
      <x-date-picker name="date_of_birth" :value="old('date_of_birth', $employee->date_of_birth ?? '')" required max="today" />
      @error('date_of_birth')
        <p class="text-red-500 font-medium text-[11px] mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Phone Number -->
    <div>
      <label for="phone" class="block text-[13px] font-medium text-gray-500 mb-1.5">Phone Number:</label>
      <input type="text" id="phone" name="phone"
        value="{{ old('phone', $employee->phone ?? '') }}"
        placeholder="+1 (XXX) XXX-XXXX"
        maxlength="17"
        required
        class="w-full bg-white rounded-base shadow border-none focus:outline-none focus:ring-0 focus:shadow-md focus:bg-gray-50 transition duration-200 sm:text-sm placeholder-gray-400">
      @error('phone')
        <p class="text-red-500 font-medium text-[11px] mt-1">{{ $message }}</p>
      @enderror
    </div>
  </div>
</div>

<!-- Employment Information Section -->
<div class="mb-6">
  <h3 class="text-base font-semibold text-gray-900 tracking-tight mb-4 border-b border-gray-200 pb-2">Employment Information</h3>
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Status -->
    <div>
      <label for="status" class="block text-[13px] font-medium text-gray-500 mb-1.5">Status:</label>
      <x-custom-select name="status" :options="[
        ['value' => 'Active', 'label' => 'Active'],
        ['value' => 'On-board', 'label' => 'On-board'],
        ['value' => 'On-Leave', 'label' => 'On-Leave'],
        ['value' => 'Terminated', 'label' => 'Terminated']
      ]" :value="old('status', $employee->status ?? '')" />
      @error('status')
        <p class="text-red-500 font-medium text-[11px] mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Position -->
    <div>
      <label for="position" class="block text-[13px] font-medium text-gray-500 mb-1.5">Position:</label>
      <input type="text" id="position" name="position" value="{{ old('position', $employee->position ?? '') }}" required
        class="w-full bg-white rounded-base shadow border-none focus:outline-none focus:ring-0 focus:shadow-md focus:bg-gray-50 transition duration-200 sm:text-sm placeholder-gray-400">
      @error('position')
        <p class="text-red-500 font-medium text-[11px] mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Department -->
    <div>
      <label for="department" class="block text-[13px] font-medium text-gray-500 mb-1.5">Department:</label>
      @php
        $deptOptions = $departments->map(fn($d) => ['value' => (string)$d->id, 'label' => $d->name])->toArray();
      @endphp
      <x-custom-select name="department" :options="$deptOptions" :value="old('department', $employee->department_id ?? '')" required />
      @error('department')
        <p class="text-red-500 font-medium text-[11px] mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Date of Employment -->
    <div>
      <label for="date_of_employment" class="block text-[13px] font-medium text-gray-500 mb-1.5">Date of Employment:</label>
      <x-date-picker name="date_of_employment" :value="old('date_of_employment', $employee->date_of_employment ?? '')" required />
      @error('date_of_employment')
        <p class="text-red-500 font-medium text-[11px] mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Employment Type -->
    <div>
      <label for="employment_type" class="block text-[13px] font-medium text-gray-500 mb-1.5">Employment Type:</label>
      <x-custom-select name="employment_type" :options="[
        ['value' => 'Full-Time', 'label' => 'Full-Time'],
        ['value' => 'Part-Time', 'label' => 'Part-Time']
      ]" :value="old('employment_type', $employee->employment_type ?? '')" />
      @error('employment_type')
        <p class="text-red-500 font-medium text-[11px] mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Contract Type -->
    <div>
      <label for="contract_type" class="block text-[13px] font-medium text-gray-500 mb-1.5">Contract Type:</label>
      <x-custom-select name="contract_type" :options="[
        ['value' => 'Permanent', 'label' => 'Permanent'],
        ['value' => 'Contract', 'label' => 'Contract'],
        ['value' => 'Intern', 'label' => 'Intern']
      ]" :value="old('contract_type', $employee->contract_type ?? '')" />
      @error('contract_type')
        <p class="text-red-500 font-medium text-[11px] mt-1">{{ $message }}</p>
      @enderror
    </div>

    <!-- Salary -->
    <div>
      <label for="salary" class="block text-[13px] font-medium text-gray-500 mb-1.5">Salary:</label>
      <input type="number" id="salary" name="salary" value="{{ old('salary', $employee->salary ?? '') }}" step="0.01" min="0" required
        class="w-full bg-white rounded-base shadow border-none focus:outline-none focus:ring-0 focus:shadow-md focus:bg-gray-50 transition duration-200 sm:text-sm placeholder-gray-400">
      @error('salary')
        <p class="text-red-500 font-medium text-[11px] mt-1">{{ $message }}</p>
      @enderror
    </div>
  </div>
</div>

<script>
(function () {
  const input = document.getElementById('phone');
  if (!input) return;

  function formatPhone(value) {
    let digits = value.replace(/\D/g, '');
    
    // If it starts with 1, it's either the country code or the prefix we added.
    // In NANP (US/Canada), area codes don't start with 1.
    if (digits.startsWith('1')) {
      digits = digits.substring(1);
    }
    
    digits = digits.slice(0, 10);
    
    let formatted = '';
    if (digits.length > 0) {
      formatted = '+1 (';
      formatted += digits.slice(0, 3);
      if (digits.length >= 4) {
        formatted += ') ' + digits.slice(3, 6);
      }
      if (digits.length >= 7) {
        formatted += '-' + digits.slice(6, 10);
      }
    }
    return formatted;
  }

  // Auto-format as the user types
  input.addEventListener('input', function (e) {
    const originalValue = this.value;
    const formatted = formatPhone(originalValue);
    
    if (formatted !== originalValue) {
      this.value = formatted;
    }
  });

  // On paste, handle formatting
  input.addEventListener('paste', function (e) {
    e.preventDefault();
    const pasted = (e.clipboardData || window.clipboardData).getData('text');
    this.value = formatPhone(pasted);
  });
})();
</script>


<div class="flex justify-start space-x-2">
  <x-primary-button class="px-3 py-1.5 text-[11px] tracking-wider uppercase">
    Submit
  </x-primary-button>
  <x-secondary-button :href="route('dashboard')" class="px-3 py-1.5 text-[11px] tracking-wider uppercase">
    Cancel
  </x-secondary-button>
</div>

{{-- Notes: 
{{ }}: This is Blade's syntax for echoing PHP data. It automatically escapes the data to prevent XSS (cross-site scripting) attacks by converting special characters (like <, >, and &) into their HTML entity equivalents. --}}