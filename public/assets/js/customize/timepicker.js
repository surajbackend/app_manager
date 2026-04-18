document.addEventListener('DOMContentLoaded', function() {
    let currentPicker = null;

    class TimePicker {
        constructor(inputId, pickerId, options) {
            this.input = document.getElementById(inputId);
            this.picker = document.getElementById(pickerId);
            this.hoursElement = this.picker.querySelector('.sts_time_picker_main .hours');
            this.minutesElement = this.picker.querySelector('.sts_time_picker_main .minutes');
            this.ampmElement = this.picker.querySelector('.sts_time_picker_main .ampm');
            this.applyButton = this.picker.querySelector('.sts_time_picker_main .apply-btn');

            this.options = options;

            this.selectedHour = null;
            this.selectedMinute = null;
            this.selectedPeriod = null;

            this.init();
        }

        init() {
            this.populateHours();
            this.populateMinutes();
            if (!this.options.use24HourFormat) {
                this.populateAMPM();
            }else{
                this.ampmElement.style.display = 'none';
            }
            this.attachEvents();
            this.setDefaultTime();
        }

        populateHours() {
            const maxHour = this.options.use24HourFormat ? 23 : 12;
            for (let hour = 1; hour <= maxHour; hour++) {
                const formattedHour = hour.toString().padStart(2, '0');
                const li = document.createElement('li');
                li.textContent = formattedHour;
                li.dataset.value = formattedHour;
                this.hoursElement.appendChild(li);
            }
        }

        populateMinutes() {
            const minInterval = this.options.minDuration;
            for (let minute = 0; minute < 60; minute += minInterval) {
                const formattedMinute = minute.toString().padStart(2, '0');
                const li = document.createElement('li');
                li.textContent = formattedMinute;
                li.dataset.value = formattedMinute;
                this.minutesElement.appendChild(li);
            }
        }

        populateAMPM() {
            const periods = ['AM', 'PM'];
            periods.forEach(period => {
                const li = document.createElement('li');
                li.textContent = period;
                li.dataset.value = period;
                this.ampmElement.appendChild(li);
            });
        }

        attachEvents() {
            this.addClickEvent(this.hoursElement, 'selectedHour');
            this.addClickEvent(this.minutesElement, 'selectedMinute');
            if (!this.options.use24HourFormat) {
                this.addClickEvent(this.ampmElement, 'selectedPeriod');
            }
            
            if(this.input){
                this.input.addEventListener('click', (event) => {
                    event.stopPropagation();
                    this.openTimePicker();
                });
            }
            
            document.addEventListener('click', (event) => {
                if (!this.picker.contains(event.target) && event.target !== this.input) {
                    this.hideTimePicker();
                }
            });

            window.addEventListener('scroll', () => {
                this.hideTimePicker();
            });

            this.applyButton.addEventListener('click', () => {
                this.applySelectedTime();
                this.hideTimePicker();
            });
        }

        addClickEvent(element, field) {
            element.querySelectorAll('li').forEach(item => {
                item.addEventListener('click', () => {
                    this[field] = item.dataset.value;
                    this.highlightSelection(element, item);
                });
            });
        }

        highlightSelection(element, selectedItem) {
            element.querySelectorAll('li').forEach(item => {
                item.classList.remove('selected');
            });
            selectedItem.classList.add('selected');
        }

        applySelectedTime() {
            const hour = this.selectedHour || this.options.defaultHour;
            const minute = this.selectedMinute || this.options.defaultMinute;
            const period = this.selectedPeriod || '';
            // const formattedHour = this.options.use24HourFormat ? hour : this.formatHourFor12Hour(hour, period);
            const formattedHour =  hour ;
            const newValue = `${formattedHour}:${minute} ${period}`.trim();

            if (this.isValidTime(newValue)) {
                this.input.value = newValue;
            }
        }

        formatHourFor12Hour(hour, period) {
            if (period === 'PM' && parseInt(hour) < 12) {
                hour = (parseInt(hour) + 12).toString().padStart(2, '0');
            } else if (period === 'AM' && parseInt(hour) === 12) {
                hour = '00';
            }
            return hour;
        }

        isValidTime(time) {
            const [hour, minute] = time.split(':');
            const [h, m] = [parseInt(hour, 10), parseInt(minute, 10)];
            const minTime = this.options.minTime.split(':');
            const maxTime = this.options.maxTime.split(':');
            const min = (parseInt(minTime[0], 10) * 60) + parseInt(minTime[1], 10);
            const max = (parseInt(maxTime[0], 10) * 60) + parseInt(maxTime[1], 10);
            const current = (h * 60) + m;

            return current >= min && current <= max && (current % this.options.minDuration === 0);
        }

        setDefaultTime() {
            let hour = this.options.defaultHour;
            let minute = this.options.defaultMinute;
            let period = this.selectedPeriod || 'AM';

            const existingValue = this.input?.value;
            if (existingValue) {
                const [inputHour, inputMinute] = existingValue.split(':');
                hour = inputHour;
                minute = inputMinute.split(' ')[0];
                period = inputMinute.split(' ')[1] || period;
            }

            this.selectOption(this.hoursElement, hour);
            this.selectOption(this.minutesElement, minute);
            if (!this.options.use24HourFormat) {
                this.selectOption(this.ampmElement, period);
            }
        }

        selectOption(element, value) {
            element.querySelectorAll('li').forEach(item => {
                if (item.dataset.value === value) {
                    item.click();
                }
            });
        }

        openTimePicker() {
            if (currentPicker && currentPicker !== this) {
                currentPicker.hideTimePicker();
            }
            this.picker.style.display = 'flex';
            const rect = this.input.getBoundingClientRect();
            this.picker.style.left = `${rect.left}px`;
            this.picker.style.top = `${rect.bottom}px`;

            currentPicker = this;
        }

        hideTimePicker() {
            this.applySelectedTime();
            this.picker.style.display = 'none';
            if (currentPicker === this) {
                currentPicker = null;
            }
        }
    }

    // Create time picker elements dynamically
    function createTimePicker(inputId, pickerId, options) {
        const existingPicker = document.getElementById(pickerId);
        if (existingPicker) {
            return new TimePicker(inputId, pickerId, options);
        }

        const timePickerHTML = `
            <div class="sts_time_picker_main" id="${pickerId}">
                <ul class="hours"></ul>
                <ul class="minutes"></ul>
                <ul class="ampm"></ul>
                <div class="button-container">
                    <button class="apply-btn">Apply</button>
                </div>
            </div>
        `;
        document.body.insertAdjacentHTML('beforeend', timePickerHTML);
        return new TimePicker(inputId, pickerId, options);
    }

    createTimePicker('hours', 'hours_picker', {
        minTime: "00:00",
        maxTime: "23:59",
        minDuration: 1,
        use24HourFormat: true,
        defaultHour: null,
        defaultMinute: null
    });
});