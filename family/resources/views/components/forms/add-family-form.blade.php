<form action="{{ route('family.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{
    // Alpine.js data store for form state, initialized with old input or defaults
    headOfFamily: {
        name: '{{ old('name', '') }}',
        surname: '{{ old('surname', '') }}',
        birthdate: '{{ old('birthdate', '') }}',
        mobile: '{{ old('mobile', '') }}',
        address: '{{ old('address', '') }}',
        state: '{{ old('state', '') }}',
        city: '{{ old('city', '') }}',
        pincode: '{{ old('pincode', '') }}',
        // Decode old hobbies array or default to an array with one empty string
        hobbies: {{ old('hobbies') ? json_encode(old('hobbies')) : '[\'\']' }},
        // Determine marital status from old input
        isMarried: '{{ old('marital_status', '') }}' === 'married',
        weddingDate: '{{ old('wedding_date', '') }}'
    },
    // Initialize family members with old input or an empty array
    familyMembers: {{ old('family_members') ? json_encode(old('family_members')) : '[]' }},

    // Function to add a new hobby field
    addHobby(person) {
        person.hobbies.push('');
    },
    // Function to remove a hobby field
    removeHobby(person, index) {
        if (person.hobbies.length > 1) {
            person.hobbies.splice(index, 1);
        }
    },
    // Function to add a new family member
    addFamilyMember() {
        this.familyMembers.push({
            name: '',
            birthdate: '',
            marital_status: 'unmarried',
            wedding_date: null,
            education: '',
            photo: null
        });
    },
    // Function to remove a family member
    removeFamilyMember(index) {
        this.familyMembers.splice(index, 1);
    }
}">
    @csrf
    <h4 class="font-bold text-lg border-b pb-2 mb-4">{{ __('Head of the Family') }}</h4>

    <!-- Head of Family Form Fields -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
            <input type="text" id="name" name="name" required x-model="headOfFamily.name" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label for="surname" class="block text-sm font-medium text-gray-700">Surname</label>
            <input type="text" id="surname" name="surname" required x-model="headOfFamily.surname" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
        <div>
            <label for="birthdate" class="block text-sm font-medium text-gray-700">Birthdate</label>
            <input type="date" id="birthdate" name="birthdate" required x-model="headOfFamily.birthdate" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <p class="text-sm text-gray-500 mt-1">Must be 21 years or older.</p>
        </div>
        <div>
            <label for="mobile" class="block text-sm font-medium text-gray-700">Mobile No</label>
            <input type="tel" id="mobile" name="mobile" required x-model="headOfFamily.mobile" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
    </div>

    <div>
        <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
        <textarea id="address" name="address" rows="3" required x-model="headOfFamily.address" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" style="padding: 10px;"></textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <label for="state" class="block text-sm font-medium text-gray-700">State</label>
            <select id="state" name="state" x-model="headOfFamily.state" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" style="height: 41px; padding-left: 10px;">
                <option value="">Select State</option>
                <option value="Maharashtra">Maharashtra</option>
                <option value="Delhi">Delhi</option>
                <option value="Karnataka">Karnataka</option>
            </select>
        </div>
        <div>
            <label for="city" class="block text-sm font-medium text-gray-700">City</label>
            <select id="city" name="city" x-model="headOfFamily.city" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" style="height: 41px; padding-left: 10px;">
                <option value="">Select City</option>
                <template x-if="headOfFamily.state === 'Maharashtra'">
                    <option value="Mumbai">Mumbai</option>
                    <option value="Pune">Pune</option>
                </template>
                <template x-if="headOfFamily.state === 'Delhi'">
                    <option value="New Delhi">New Delhi</option>
                    <option value="Ghaziabad">Ghaziabad</option>
                </template>
                <template x-if="headOfFamily.state === 'Karnataka'">
                    <option value="Bengaluru">Bengaluru</option>
                    <option value="Mysore">Mysore</option>
                </template>
            </select>
        </div>
        <div>
            <label for="pincode" class="block text-sm font-medium text-gray-700">Pincode</label>
            <input type="text" id="pincode" name="pincode" required x-model="headOfFamily.pincode" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Marital Status</label>
        <div class="mt-2 space-y-2">
            <div class="flex items-center">
                <input id="married" name="marital_status" type="radio" value="married" @change="headOfFamily.isMarried = true" :checked="headOfFamily.isMarried" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                <label for="married" class="ml-3 block text-sm font-medium text-gray-700">Is Married</label>
            </div>
            <div class="flex items-center">
                <input id="unmarried" name="marital_status" type="radio" value="unmarried" @change="headOfFamily.isMarried = false" :checked="!headOfFamily.isMarried" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                <label for="unmarried" class="ml-3 block text-sm font-medium text-gray-700">Is Unmarried</label>
            </div>
        </div>

        <div x-show="headOfFamily.isMarried" x-transition class="mt-4">
            <label for="wedding_date" class="block text-sm font-medium text-gray-700">Wedding Date</label>
            <input type="date" id="wedding_date" name="wedding_date" x-model="headOfFamily.weddingDate" :required="headOfFamily.isMarried" :disabled="!headOfFamily.isMarried" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700">Hobbies</label>
        <div id="hobbies-container" class="mt-2 flex flex-wrap items-center gap-4">
            <!-- Use x-for to render hobby fields dynamically -->
            <template x-for="(hobby, index) in headOfFamily.hobbies" :key="index">
                <div class="flex items-center space-x-2 hobby-item">
                    <input type="text" :id="`hobbies-${index}`" :name="`hobbies[${index}]`" x-model="headOfFamily.hobbies[index]" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Enter a hobby">
                    <button type="button" @click="removeHobby(headOfFamily, index)" class="text-red-500 hover:text-red-700 remove-hobby-btn" x-show="headOfFamily.hobbies.length > 1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </template>
        </div>
        <button type="button" @click="addHobby(headOfFamily)" id="add-hobby-btn" class="mt-2 text-indigo-600 hover:text-indigo-900 font-semibold border border-indigo-600 rounded-md py-1 px-3">
            + Add Hobby
        </button>
    </div>

    <div>
        <label for="photo" class="block text-sm font-medium text-gray-700">Photo</label>
        <input type="file" id="photo" name="photo" class="mt-1 block w-full text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
    </div>

    <h4 class="font-bold text-lg border-b pb-2 mb-4 mt-8">{{ __('Family Members') }}</h4>
    <div id="family-members-container" class="space-y-6">
        <!-- Use x-for to render family member fields dynamically -->
        <template x-for="(member, index) in familyMembers" :key="index">
            <div class="family-member-item p-4 border border-gray-200 rounded-md bg-gray-50 relative">
                <button type="button" @click="removeFamilyMember(index)" class="absolute top-2 right-2 text-red-500 hover:text-red-700">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
                <h5 class="font-semibold text-md mb-3" x-text="`Member #${index + 1}`"></h5>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label :for="`family-members-name-${index}`" class="block text-sm font-medium text-gray-700">Name</label>
                        <input type="text" :id="`family-members-name-${index}`" :name="`family_members[${index}][name]`" x-model="member.name" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label :for="`family-members-birthdate-${index}`" class="block text-sm font-medium text-gray-700">Birthdate</label>
                        <input type="date" :id="`family-members-birthdate-${index}`" :name="`family_members[${index}][birthdate]`" x-model="member.birthdate" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700">Marital Status</label>
                    <div class="mt-2 space-y-2">
                        <div class="flex items-center">
                            <input :id="`member-married-${index}`" :name="`family_members[${index}][marital_status]`" type="radio" value="married" @change="member.marital_status = 'married'" :checked="member.marital_status === 'married'" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                            <label :for="`member-married-${index}`" class="ml-3 block text-sm font-medium text-gray-700">Is Married</label>
                        </div>
                        <div class="flex items-center">
                            <input :id="`member-unmarried-${index}`" :name="`family_members[${index}][marital_status]`" type="radio" value="unmarried" @change="member.marital_status = 'unmarried'" :checked="member.marital_status === 'unmarried'" class="h-4 w-4 text-indigo-600 border-gray-300 focus:ring-indigo-500">
                            <label :for="`member-unmarried-${index}`" class="ml-3 block text-sm font-medium text-gray-700">Is Unmarried</label>
                        </div>
                    </div>
                    <div x-show="member.marital_status === 'married'" x-transition class="mt-4">
                        <label :for="`member-wedding-date-${index}`" class="block text-sm font-medium text-gray-700">Wedding Date</label>
                        <input type="date" :id="`member-wedding-date-${index}`" :name="`family_members[${index}][wedding_date]`" x-model="member.wedding_date" :required="member.marital_status === 'married'" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
                <div class="mt-4">
                    <label :for="`family-members-education-${index}`" class="block text-sm font-medium text-gray-700">Education</label>
                    <input type="text" :id="`family-members-education-${index}`" :name="`family_members[${index}][education]`" x-model="member.education" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="mt-4">
                    <label :for="`family-members-photo-${index}`" class="block text-sm font-medium text-gray-700">Photo</label>
                    <input type="file" :id="`family-members-photo-${index}`" :name="`family_members[${index}][photo]`" class="mt-1 block w-full text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                </div>
            </div>
        </template>
    </div>
    <button type="button" @click="addFamilyMember" id="add-member-btn" class="mt-4 text-indigo-600 hover:text-indigo-900 text-sm font-semibold">
        + Add Family Member
    </button>

    <div class="flex justify-end mt-8">
        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 active:bg-gray-900 focus:outline-none focus:border-gray-900 focus:ring ring-gray-300 disabled:opacity-25 transition ease-in-out duration-150">
            Save Family
        </button>
    </div>
</form>
