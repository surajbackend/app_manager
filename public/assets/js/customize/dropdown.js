
{/* 
    This field is mandatory inside the option. Pass your value here.
    The select dropdown is customized using CSS and JavaScript.
    Editing this will affect the entire page where it is used.

    <div class="dropdown-csc" data-case="uppercase" data-first-option="false" data-highlight="false">
        <div class="dropdown-cs">
            <div class="dropdown-select-selected">choose one</div>
            <select name="">
                <option value="">choose one</option>
            </select>
        </div>
    </div> 
*/}

const customDropDown = {
    DROPDOWN_CSC: '.dropdown-csc', // csc - custom select container
    DROPDOWN_CS: '.dropdown-cs',   // cs - custom select
    DROPDOWN_SELECT_SELECTED: '.dropdown-select-selected',
    SELECT_ITEMS: '.select-items',

    /* A function that will close all select boxes in the document, except the current select box: */
    closeAllSelect: function (elmnt) {
        const x = document.querySelectorAll(this.SELECT_ITEMS);
        const y = document.querySelectorAll(this.DROPDOWN_SELECT_SELECTED);

        if (!$(this.SELECT_ITEMS + ' li').hasClass('same-as-selected')) {
            $(this.SELECT_ITEMS).animate({ scrollTop: 0 }, 500);
        }

        x.forEach(item => {
            if (elmnt !== item.previousSibling) {
                item.classList.add('select-hide');

                // Get all child elements of 'item'
                item.querySelectorAll('*').forEach(child => {
                    child.classList.remove('focus_li');
                });
            }
        });

        y.forEach(selected => {
            if (elmnt !== selected) {
                selected.classList.remove('select-arrow-active');
            }
        });
    },

    /* A function to create and append the selected div */
    createSelectedDiv: function (container, select) {

        const selectedDiv = document.createElement('div');

        if($(container).data('highlight') === true){
            selectedDiv.className = 'dropdown-select-selected selectedText';    
        }else{
            selectedDiv.className = 'dropdown-select-selected';
        }
        
        selectedDiv.textContent = select.options[select.selectedIndex].textContent;
        container.querySelector(this.DROPDOWN_CS).appendChild(selectedDiv);
        return selectedDiv;
    },

    /* A function to create and append the options div */
    createOptionsDiv: function (container, select) {
        const optionsDiv = document.createElement('ul');
        optionsDiv.className = 'select-items select-hide search_for_drop_down_c';

        for (let i = 0; i < select.length; i++) {
            const optionDiv = document.createElement('li');
            optionDiv.textContent = select.options[i].textContent;

            optionDiv.addEventListener('click', function () {
                customDropDown.optionSelected(this, select, optionsDiv);
            });

            optionsDiv.appendChild(optionDiv);
        }

        container.querySelector(this.DROPDOWN_CS).appendChild(optionsDiv);

        // Adjust the width of the dropdown based on the widest option
        this.updateDropdownWidth(container);

        return optionsDiv;
    },

    /* A function to handle the selection of an option */
    optionSelected: function (selectedOption, select, optionsDiv) {
        const selectedDiv = selectedOption.parentNode.previousSibling;

        select.selectedIndex = Array.from(select.options).findIndex(option => option.textContent === selectedOption.textContent);
        selectedDiv.textContent = selectedOption.textContent;

        const sameAsSelected = optionsDiv.querySelector('.same-as-selected');
        if (sameAsSelected) {
            sameAsSelected.classList.remove('same-as-selected');
        }
        selectedOption.classList.add('same-as-selected');

        selectedDiv.classList.add('selectedText');

        // Get the color from the selected option and apply it to the selectedDiv
        const selectedColor = window.getComputedStyle(selectedOption).color;
        selectedDiv.style.color = selectedColor;

        // Close the dropdown and trigger the change event
        selectedDiv.click();

        const event = new Event('change');
        select.dispatchEvent(event);

        // Adjust the width of the dropdown after selection
        this.updateDropdownWidth(selectedDiv.closest(this.DROPDOWN_CSC));
    },

    /* A function to create and append the options div */
    createOptionsDiv: function (container, select) {
        const optionsDiv = document.createElement('ul');
        optionsDiv.className = 'select-items select-hide search_for_drop_down_c';

        Array.from(select.options).forEach((option, index) => {
            const optionDiv = document.createElement('li');
            optionDiv.textContent = option.textContent;

            // Apply custom disabled style for options with empty value
            if (!option.value) {
                optionDiv.classList.add('custom-disabled-option');
            }

            // Add event listener to handle option selection
            optionDiv.addEventListener('click', function () {
                customDropDown.optionSelected(this, select, optionsDiv);
            });

            optionsDiv.appendChild(optionDiv);
        });

        container.querySelector(this.DROPDOWN_CS).appendChild(optionsDiv);
        return optionsDiv;
    },


    /* A function to update the width of the dropdown based on the largest li */
    updateDropdownWidth: function (container) {
        const optionsDiv = container.querySelector(this.SELECT_ITEMS);
        const listItems = optionsDiv.querySelectorAll('li');
        let maxWidth = 0;
        let originalDisplay = optionsDiv.style.display;

        // Temporarily show the optionsDiv if it's hidden to measure width
        optionsDiv.style.display = 'block';

        listItems.forEach(item => {
            // Create a temporary span to measure the content width
            const tempSpan = document.createElement('span');
            tempSpan.style.visibility = 'hidden'; // Hide the span
            tempSpan.style.whiteSpace = 'nowrap'; // Prevent wrapping
            tempSpan.textContent = item.textContent; // Copy the text content
            document.body.appendChild(tempSpan); // Temporarily add to the document to measure

            const itemWidth = tempSpan.scrollWidth; // Measure the width of the content
            if (itemWidth > maxWidth) {
                maxWidth = itemWidth;
            }

            document.body.removeChild(tempSpan); // Clean up
        });

        // Restore the original display property
        optionsDiv.style.display = originalDisplay;

        // Set the width of the dropdown container based on the maximum content width
        container.style.width = (maxWidth + 100) + 'px'; // Adding some padding for comfort
    },


    /* A function to initialize the custom select elements */
    init: function () {
        $('.dropdown-select-selected').hide();
        const customSelectContainers = document.querySelectorAll(this.DROPDOWN_CSC);

        customSelectContainers.forEach(container => {
            const select = container.querySelector('select');

            const selectedDiv = customDropDown.createSelectedDiv(container, select);
            const optionsDiv = customDropDown.createOptionsDiv(container, select);

            selectedDiv.addEventListener('click', function (e) {
                e.stopPropagation();
                customDropDown.closeAllSelect(selectedDiv);
                optionsDiv.classList.toggle('select-hide');
                selectedDiv.classList.toggle('select-arrow-active');
            });
        });

        document.addEventListener('click', () => {
            customDropDown.closeAllSelect();
        });

        document.querySelectorAll(this.DROPDOWN_CSC).forEach(container => {
            let textCase = container.getAttribute('data-case');

            if (textCase) {
                container.querySelectorAll(this.DROPDOWN_SELECT_SELECTED + ', ' + this.SELECT_ITEMS + ' li').forEach(element => {
                    element.style.textTransform = textCase;
                });
            }
        });
        document.querySelectorAll(this.DROPDOWN_CSC).forEach(container => {
            let firstOption = container.getAttribute('data-first-option');
            if (!firstOption) {
                const firstOptionItem = container.querySelector(this.SELECT_ITEMS + ' li:nth-of-type(1)');
                if (firstOptionItem) {
                    firstOptionItem.style.color = '#99A0B0';
                    firstOptionItem.style.pointerEvents = 'none';
                }
            }
        });
    }
};

function initializeCustomSelect() {
    customDropDown.init();
}

document.addEventListener('DOMContentLoaded', initializeCustomSelect);

let lastPressedKeyCount = 0;
let lastPressedKey = '';
// Add keydown event listener to the document
document.addEventListener('keypress', function (event) {
    const dropdownElement = document.querySelectorAll('.search_for_drop_down_c');

    if (dropdownElement) {
        let visibleElement = null;

        for (let i = 0; i < dropdownElement.length; i++) {
            const element = dropdownElement[i];

            // Check if the element is visible
            if (element.offsetParent !== null) {  // Visible element
                visibleElement = element;
                break;  // Stop at the first visible element
            }
        }

        if (visibleElement) {
            let event_key = event.key;
            if (lastPressedKey === '') {
                lastPressedKey = event_key;
            } else if (lastPressedKey === event_key) {
                lastPressedKeyCount++;
            } else {
                lastPressedKey = event_key;
                lastPressedKeyCount = 0;
            }

            const liElements = visibleElement.querySelectorAll('li');
            let allMatches = [];

            for (let i = 0; i < liElements.length; i++) {
                const li = liElements[i];
                const text = li.textContent.trim();
                if (text.startsWith(event_key.toUpperCase()) || text.startsWith(event_key.toLowerCase())) {
                    allMatches.push(li);
                }
                li.classList.remove('focus_li');
            }

            if (allMatches.length > 0) {
                let focusIndex = lastPressedKeyCount % allMatches.length;

                if (allMatches[focusIndex]) {
                    let li = allMatches[focusIndex];
                    li.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    li.classList.add('focus_li');
                } else {
                    let li = allMatches[0];
                    li.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    li.classList.add('focus_li');
                }
            }

        }
    } else {
        lastPressedKey = '';
        lastPressedKeyCount = '';
    }


});
