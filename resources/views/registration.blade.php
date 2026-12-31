@extends("layouts.frontend")

@section('title', __('Pendaftaran Anggota'))

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
        <div class="bg-gray-900 dark:bg-gray-950 p-8 text-white text-center">
            <h1 class="text-3xl font-bold mb-2">{{ __('messages.registration_form') }}</h1>
            <p class="text-gray-300">{{ __('messages.registration_desc') }}</p>
        </div>
        
        <div class="p-8">
            @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-8 rounded-r-md">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
            @endif

            <form action="{{ route('registration.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6"
                toolname="register_dewa_motekar_member"
                tooldescription="Submit a new member registration application for Dewa Motekar Cultural Arts Studio.">
                @csrf
                
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('messages.full_name') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" required class="w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2.5 bg-white dark:bg-gray-700 text-gray-900 dark:text-white" value="{{ old('name') }}">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="birth_place" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Tempat Lahir') }} <span class="text-red-500">*</span></label>
                        <input type="text" name="birth_place" id="birth_place" required class="w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2.5 bg-white dark:bg-gray-700 text-gray-900 dark:text-white" value="{{ old('birth_place') }}">
                        @error('birth_place') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="birth_date" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Tanggal Lahir') }} <span class="text-red-500">*</span></label>
                        <input type="date" name="birth_date" id="birth_date" required class="w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2.5 bg-white dark:bg-gray-700 text-gray-900 dark:text-white" value="{{ old('birth_date') }}">
                        @error('birth_date') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="class_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Kelas') }} <span class="text-red-500">*</span></label>
                    <input type="text" name="class_name" id="class_name" required class="w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2.5 bg-white dark:bg-gray-700 text-gray-900 dark:text-white" value="{{ old('class_name') }}" placeholder="{{ __('Contoh: Kelas Tari Tradisional, dsb.') }}">
                    @error('class_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('messages.whatsapp_number') }} <span class="text-red-500">*</span></label>
                        <input type="tel" name="phone" id="phone" required class="w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2.5 bg-white dark:bg-gray-700 text-gray-900 dark:text-white" value="{{ old('phone') }}">
                        @error('phone') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('messages.email') }} <span class="text-gray-400 text-xs">{{ __('messages.optional') }}</span></label>
                        <input type="email" name="email" id="email" class="w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2.5 bg-white dark:bg-gray-700 text-gray-900 dark:text-white" value="{{ old('email') }}">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('messages.full_address') }} <span class="text-red-500">*</span></label>
                    <textarea name="address" id="address" rows="3" required class="w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2.5 bg-white dark:bg-gray-700 text-gray-900 dark:text-white">{{ old('address') }}</textarea>
                    @error('address') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="division_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('messages.division_interest') }} <span class="text-red-500">*</span></label>
                    <select name="division_id" id="division_id" required class="w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2.5 bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                        <option value="">{{ __('messages.select_division') }}</option>
                        @foreach($divisions as $division)
                            <option value="{{ $division->id }}" {{ old('division_id') == $division->id ? 'selected' : '' }}>{{ $division->getTranslation('name') }}</option>
                        @endforeach
                    </select>
                    @error('division_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="reason" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('messages.reason') }} <span class="text-red-500">*</span></label>
                    <textarea name="reason" id="reason" rows="4" required class="w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2.5 bg-white dark:bg-gray-700 text-gray-900 dark:text-white">{{ old('reason') }}</textarea>
                    @error('reason') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="payment_proof" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">{{ __('Bukti Transfer / Bayar') }} <span class="text-red-500">*</span></label>
                    <input type="file" name="payment_proof" id="payment_proof" accept="image/*" required class="w-full rounded-md border-gray-300 dark:border-gray-600 shadow-sm focus:border-blue-500 focus:ring-blue-500 border p-2.5 bg-white dark:bg-gray-700 text-gray-900 dark:text-white">
                    <p class="text-xs text-gray-500 mt-1">{{ __('Maksimal 5MB, format gambar (JPG/PNG).') }}</p>
                    @error('payment_proof') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-4">
                    <button type="submit" class="site-button site-button--wine w-full py-3 px-4 text-sm">
                        {{ __('messages.submit_registration') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
