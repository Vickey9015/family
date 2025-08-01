@props(['index'])

<div class="p-4 border border-gray-200 rounded-md bg-gray-50 relative family-member-item">
    <h5 class="font-semibold text-gray-800 mb-4 member-title">Member #{{ $index + 1 }}</h5>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" name="family_members[{{ $index }}][name]" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700">Birthdate</label>
            <input type="date" name="family_members[{{ $index }}][birthdate]" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
    </div>

    <div class="mt-4 marital-status-group">
        <label class="block text-sm font-medium text-gray-700">Marital Status</label>
        <div class="mt-2 space-y-2">
            <div class="flex items-center">
                <input id="married-{{ $index }}" name="family_members[{{ $index }}][marital_status]" type="radio" value="married" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500 marital-status-radio">
                <label for="married-{{ $index }}" class="ml-3 block text-sm font-medium text-gray-700">Is Married</label>
            </div>
            <div class="flex items-center">
                <input id="unmarried-{{ $index }}" name="family_members[{{ $index }}][marital_status]" type="radio" value="unmarried" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500 marital-status-radio" checked>
                <label for="unmarried-{{ $index }}" class="ml-3 block text-sm font-medium text-gray-700">Is Unmarried</label>
            </div>
        </div>
        <div class="mt-4 wedding-date-field hidden">
            <label class="block text-sm font-medium text-gray-700">Wedding Date</label>
            <input type="date" name="family_members[{{ $index }}][wedding_date]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
    </div>

    <div class="mt-4">
        <label class="block text-sm font-medium text-gray-700">Education</label>
        <input type="text" name="family_members[{{ $index }}][education]" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
    </div>

    <div class="mt-4">
        <label class="block text-sm font-medium text-gray-700">Photo</label>
        <input type="file" name="family_members[{{ $index }}][photo]" class="mt-1 block w-full text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
    </div>
    <div class="absolute top-4 right-4">
        <button type="button" class="text-red-500 hover:text-red-700 remove-member-btn hidden">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
            </svg>
        </button>
    </div>
</div>