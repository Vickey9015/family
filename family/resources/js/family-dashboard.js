import $ from 'jquery';

$(document).ready(function() {
    // --- Hobbies Logic ---
    // Handle adding a new hobby field
    $('#add-hobby-btn').click(function() {
        var newHobbyHtml = `
            <div class="flex items-center space-x-2 hobby-item">
                <input type="text" name="hobbies[]" required class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Enter a hobby">
                <button type="button" class="text-red-500 hover:text-red-700 remove-hobby-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </button>
            </div>
        `;
        $('#hobbies-container').append(newHobbyHtml);
        // Ensure remove button is visible if more than one hobby item exists
        $('.remove-hobby-btn').removeClass('hidden');
    });

    // Handle removing a hobby field
    $(document).on('click', '.remove-hobby-btn', function() {
        $(this).closest('.hobby-item').remove();
        if ($('.hobby-item').length === 1) {
            $('.remove-hobby-btn').addClass('hidden');
        }
    });

    // --- Family Members Logic ---
    // Get the initial member item HTML string from the rendered component for cloning
    const initialMemberHtml = $('.family-member-item').first().prop('outerHTML');

    // Handle adding a new family member
    $('#add-member-btn').click(function() {
        console.log('added member')
        const memberCount = $('.family-member-item').length;
        const newIndex = memberCount;

        // Create a new member item by cloning the initial template
        const newMember = $(initialMemberHtml);

        // Update the title with the new member number
        newMember.find('.member-title').text(`Member #${newIndex + 1}`);

        // Update the name and id attributes with the new index
        newMember.find('input, select, label').each(function() {
            const oldName = $(this).attr('name');
            const oldId = $(this).attr('id');
            const oldFor = $(this).attr('for');

            if (oldName) {
                const newName = oldName.replace(/\[\d+\]/g, `[${newIndex}]`);
                $(this).attr('name', newName);
            }
            if (oldId) {
                const newId = oldId.replace(/-\d+/, `-${newIndex}`);
                $(this).attr('id', newId);
            }
            if (oldFor) {
                const newFor = oldFor.replace(/-\d+/, `-${newIndex}`);
                $(this).attr('for', newFor);
            }
        });

        // Reset all input values in the new member item
        newMember.find('input[type="text"], input[type="date"], input[type="file"]').val('');
        newMember.find('input[type="radio"]').prop('checked', false);
        newMember.find('input[value="unmarried"]').prop('checked', true); // Default to 'unmarried'
        newMember.find('.wedding-date-field').addClass('hidden');

        // Show the remove button for the new member
        newMember.find('.remove-member-btn').removeClass('hidden');

        // Append the new member to the container
        $('#family-members-container').append(newMember);

        // Ensure remove buttons are visible on all existing fields if more than one
        if ($('.family-member-item').length > 1) {
             $('.remove-member-btn').removeClass('hidden');
        }
    });

    // Handle removing a family member
    $(document).on('click', '.remove-member-btn', function() {
        const memberToRemove = $(this).closest('.family-member-item');
        memberToRemove.remove();

        // Re-index the remaining members and update their titles
        $('.family-member-item').each(function(index) {
            $(this).find('.member-title').text(`Member #${index + 1}`);
            $(this).find('input, select, label').each(function() {
                const oldName = $(this).attr('name');
                const oldId = $(this).attr('id');
                const oldFor = $(this).attr('for');

                if (oldName) {
                    const newName = oldName.replace(/\[\d+\]/g, `[${index}]`);
                    $(this).attr('name', newName);
                }
                if (oldId) {
                    const newId = oldId.replace(/-\d+/, `-${index}`);
                    $(this).attr('id', newId);
                }
                if (oldFor) {
                    const newFor = oldFor.replace(/-\d+/, `-${index}`);
                    $(this).attr('for', newFor);
                }
            });
        });

        // If only one member item remains, hide its remove button
        if ($('.family-member-item').length === 1) {
            $('.remove-member-btn').addClass('hidden');
        }
    });

    // Toggle wedding date field based on radio button
    $(document).on('change', '.marital-status-radio', function() {
        const parentItem = $(this).closest('.family-member-item');
        if ($(this).val() === 'married') {
            parentItem.find('.wedding-date-field').removeClass('hidden');
            parentItem.find('.wedding-date-field input').attr('required', true);
        } else {
            parentItem.find('.wedding-date-field').addClass('hidden');
            parentItem.find('.wedding-date-field input').attr('required', false);
        }
    });

    // Initial check for hobby remove button visibility on page load
    if ($('.hobby-item').length === 1) {
        $('.remove-hobby-btn').addClass('hidden');
    }
    // Initial check for family member remove button visibility on page load
    if ($('.family-member-item').length === 1) {
        $('.remove-member-btn').addClass('hidden');
    }
});