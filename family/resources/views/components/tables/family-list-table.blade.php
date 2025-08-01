<div x-data="{
    // Alpine.js data to manage the modal state and helper functions
    showModal: false,
    modalMembers: [],
    headOfFamily: null,
    
    // Function to format a raw date string into a readable format
    formatDate(dateString) {
        if (!dateString) return '—';
        const date = new Date(dateString);
        return date.toLocaleDateString('en-US', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    },

    // Function to open the modal and populate with member data
    openModal(family) {
        this.headOfFamily = family;
        this.modalMembers = family.members;
        this.showModal = true;
    },

    // Function to close the modal
    closeModal() {
        this.showModal = false;
        this.modalMembers = [];
        this.headOfFamily = null;
    }
}" class="overflow-x-auto">

    <!-- Main Table to List Families -->
    <table class="min-w-full divide-y divide-gray-200 rounded-md overflow-hidden shadow-lg">
        <thead class="bg-indigo-600">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Photo</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Family Head</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">Address</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-white uppercase tracking-wider">No. of Members</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse ($families as $family)
                <tr class="hover:bg-gray-50 transition duration-150 ease-in-out">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        <img src="{{ $family->head_photo_path ? '/storage/' . $family->head_photo_path : 'https://placehold.co/40x40/f3f4f6/a1a1aa?text=No+Photo' }}" alt="Head of Family Photo" class="w-10 h-10 rounded-full object-cover">
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $family->head_name }} {{ $family->head_surname }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">{{ $family->head_address }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-600 font-bold cursor-pointer hover:underline" @click="openModal({{ json_encode($family) }})">
                        {{ count($family->members) + 1 }} <!-- +1 for the head of family -->
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-center">No family records found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Modal for Family Members -->
    <div x-show="showModal" class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true" style="display: none;">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Background overlay -->
            <div x-show="showModal" x-transition.opacity.duration.300ms class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeModal()" aria-hidden="true"></div>

            <!-- Modal panel -->
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div x-show="showModal" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="inline-block align-bottom bg-white rounded-lg px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-3xl sm:w-full sm:p-6">
                <div class="absolute top-0 right-0 pt-4 pr-4">
                    <button type="button" @click="closeModal()" class="bg-white rounded-md text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        <span class="sr-only">Close</span>
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div>
                    <div class="text-center">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">Family of <span x-text="headOfFamily?.head_name"></span></h3>
                    </div>
                    <div class="mt-5">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Photo</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Birthdate</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Marital Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <!-- Head of Family row in the modal -->
                                <template x-if="headOfFamily">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <img :src="headOfFamily.head_photo_path ? '/storage/' + headOfFamily.head_photo_path : 'https://placehold.co/40x40/f3f4f6/a1a1aa?text=No+Photo'" alt="Head of Family Photo" class="w-10 h-10 rounded-full object-cover">
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900" x-text="`${headOfFamily.head_name} ${headOfFamily.head_surname} (Head)`"></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="formatDate(headOfFamily.head_birthdate)"></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="headOfFamily.head_is_married ? 'Married' : 'Unmarried'"></td>
                                    </tr>
                                </template>
                                <!-- Family Members rows in the modal -->
                                <template x-for="member in modalMembers" :key="member.id">
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            <img :src="member.photo_path ? '/storage/' + member.photo_path : 'https://placehold.co/40x40/f3f4f6/a1a1aa?text=No+Photo'" alt="Family Member Photo" class="w-10 h-10 rounded-full object-cover">
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="member.name"></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="formatDate(member.birthdate)"></td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="member.is_married ? 'Married' : 'Unmarried'"></td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
