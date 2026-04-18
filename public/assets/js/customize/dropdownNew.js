var CustomSelect = {
    lastClickedSelectId: null, // Track the last clicked select

    init: function (selector) {
        // Iterate over each select element in the provided selector (cs-dropdown)
        $(selector).each(function () {
            var $this = $(this),
                numberOfOptions = $this.children('option').length;

            // Hide the original select
            $this.addClass('s-hidden');

            // Wrap select in a div and add a styled div
            $this.wrap('<div class="swc-select"></div>');
            $this.after('<div class="styledSelect"></div>');

            // Cache the styled div and set the selected option, but ignore disabled options
            var $styledSelect = $this.next('div.styledSelect');
            var $selectedOption = $this.children('option:selected');
            var isDisabled = $selectedOption.is(':disabled');

            // Set the text of styled select and add gray color if the option is disabled
            $styledSelect.text($selectedOption.length ? $selectedOption.text() : 'Choose one');
            if (isDisabled) {
                $styledSelect.css('color', '#ccc'); // Apply gray color to the disabled option
            }

            // Create an unordered list after the styled select div
            var $list = $('<ul />', {
                'class': 'options'
            }).insertAfter($styledSelect);

            // Add options to the list, taking care of disabled options
            for (var i = 0; i < numberOfOptions; i++) {
                var $option = $this.children('option').eq(i);
                var $listItem = $('<li />', {
                    text: $option.text(),
                    rel: $option.val(),
                    class: $option.is(':disabled') ? 'disabled' : ''
                }).appendTo($list);

                // Disable list items that correspond to disabled options
                if ($option.is(':disabled')) {
                    $listItem.addClass('disabled').css('color', 'rgb(153, 160, 176)'); // Styling for disabled
                }
            }

            // Cache the list items
            var $listItems = $list.children('li');

            // Toggle dropdown visibility and track the clicked dropdown
            $styledSelect.click(function (e) {
                e.stopPropagation();

                // Track the select element's ID when clicked
                CustomSelect.lastClickedSelectId = $this.attr('id');

                $('div.styledSelect.active').each(function () {
                    $(this).removeClass('active').next('ul.options').hide();
                });
                $(this).toggleClass('active').next('ul.options').toggle();
            });

            // Handle list item click, ignoring disabled items
            $listItems.click(function (e) {
                e.stopPropagation();
                if ($(this).hasClass('disabled')) {
                    return; // Ignore click for disabled items
                }

                var selectedText = $(this).text();
                var selectedValue = $(this).attr('rel');

                // Update the styled div and hidden select
                $styledSelect.text(selectedText).removeClass('active');
                $this.val(selectedValue);
                $list.hide();

                // Reset color to default for active selection
                $styledSelect.css('color', '#000');

                // Trigger change event (for external usage)
                $this.trigger('change');
            });

            // Hide the dropdown if clicking outside
            $(document).click(function () {
                $styledSelect.removeClass('active');
                $list.hide();
            });
        });
    },

    getLastClickedValue: function () {
        // Return the selected value of the last clicked select element
        if (CustomSelect.lastClickedSelectId) {
            return $('#' + CustomSelect.lastClickedSelectId).val();
        }
        return null; // Return null if no select has been clicked
    }
};

// Initialize the custom selects specifically for `.cs-dropdown`
CustomSelect.init('.sw-cs-dropdown');
