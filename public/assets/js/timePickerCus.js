const TimePicker = {
    isDragging: false,
    currentAngle: 0,
    activePickerId: null,

    init: function () {
        this.cacheDom();
        this.bindEvents();
        this.initializePicker();
    },

    cacheDom: function () {
        this.$body = $('body');
        this.$overlayTimer = $('.overlayTimer');
        this.$timeOkeBtn = $('.timeOkeBtn');
        this.$cancelBtn = $('.canceBtn');
        this.$morEve = $('.morEve');
        this.$switchBtnKey = $('.switchBtn_key');
        this.$switchBtnClk = $('.switchBtn_clk');
        this.$iconCircl = document.querySelector('.iconCircl');
        this.$timePickerDot = document.querySelector('.timepicker_dot');
        this.$timeCircle = document.querySelector('.timeCircle');
        this.$numb1 = document.querySelector('.nume2');
        this.$nume3 = document.querySelector('.nume3');
        this.$timeNumbers = document.querySelectorAll('.numberTime span');
        this.$hourInput = document.querySelector('.hourSec');
        this.$minuteInput = document.querySelector('.minuteSec');
        this.$numberTime = document.querySelector('.numberTime');
        this.$spans = this.$numberTime.querySelectorAll('span');
    },

    bindEvents: function () {
        this.$body.on('click', '.timeSetBox, .clockIcon', this.showOverlay.bind(this));
        this.$timeOkeBtn.on('click', this.setTime.bind(this));
        this.$cancelBtn.on('click', this.hideOverlay.bind(this));
        this.$morEve.on('click', this.toggleMorEve.bind(this));
        this.$switchBtnKey.on('click', this.switchToKey.bind(this));
        this.$switchBtnClk.on('click', this.switchToClock.bind(this));

        this.$iconCircl.addEventListener('mousedown', this.handleStart.bind(this));
        this.$iconCircl.addEventListener('touchstart', this.handleStart.bind(this));
        document.addEventListener('mousemove', this.handleMove.bind(this));
        document.addEventListener('touchmove', this.handleMove.bind(this));
        document.addEventListener('mouseup', this.handleEnd.bind(this));
        document.addEventListener('touchend', this.handleEnd.bind(this));
        this.$numberTime.addEventListener('click', this.handleNumberTimeClick.bind(this));
        this.$body.on('click', '.timeNumber input', this.activateInput.bind(this));
    },

    showOverlay: function (e) {
        const timeSetBox = $(e.currentTarget);
        this.activePickerId = timeSetBox.data('picker-id');
        this.$overlayTimer.show();
        document.querySelector('.joiLine').style.transform = 'rotate(0deg)';
        $('.numb1').val('');

        const timeString = timeSetBox.val(); // e.g., "09:00 AM"
        const [time, period] = timeString.split(' '); // Extract time and period (AM/PM)
        const [hours, minutes] = time.split(':'); // Split time into hours and minutes

        // Format hours and minutes
        const formattedHours = hours.padStart(2, '0');
        const formattedMinutes = minutes.padStart(2, '0');

        if ($('.nume2').hasClass('timeFieldActi')) {
            this.setRotationAngle(formattedHours, $(this).text(), 'hour');
        } else if ($('.nume3').hasClass('timeFieldActi')) {
            this.setRotationAngle(formattedMinutes, $(this).text(), 'min');
        }

        // Set the formatted values to input fields
        $('.nume2').val(formattedHours);
        $('.nume3').val(formattedMinutes);

        // Update AM/PM buttons
        $('.morEve').removeClass('morEve_act'); // Remove active class from all buttons
        $('.morEve').each(function () {
            if ($(this).text() === period) {
                $(this).addClass('morEve_act'); // Add active class to the correct button
            }
        });

        // Calculate and set rotation angle based on time
        this.setRotationAngle(formattedHours, period);
    },

    hideOverlay: function () {
        this.$overlayTimer.hide();
        this.activePickerId = null;
    },

    setTime: function () {
        const inputValue1 = $('.nume2').val();
        const inputValue2 = $('.nume3').val();
        const morEveBtn = $('.morEve.morEve_act').text();
        const hours = inputValue1 ? inputValue1 : '12';
        const minutes = inputValue2 ? inputValue2 : '00';
        $(`.timeSetBox[data-picker-id="${this.activePickerId}"]`).val(hours + ':' + minutes + ' ' + morEveBtn);
        this.$overlayTimer.hide();
    },

    toggleMorEve: function (e) {
        this.$morEve.removeClass('morEve_act');
        $(e.currentTarget).addClass('morEve_act');
    },

    switchToKey: function () {
        this.toggleElements(false);
        $('.numb1').removeAttr('readonly').val('');
    },

    switchToClock: function () {
        this.toggleElements(true);
        $('.numb1').val('').attr('readonly', true);
    },

    toggleElements: function (show) {
        $('.timeCircle, .switchBtn_key').toggle(show);
        $('.switchBtn_clk').toggle(!show);
        $('.timePicker').css('height', show ? 'auto' : 'auto');
        document.querySelector('.joiLine').style.transform = 'rotate(0deg)';
    },

    handleStart: function (e) {
        e.preventDefault();
        this.isDragging = true;
    },

    handleMove: function (e) {
        if (this.isDragging) {
            const touch = this.getTouchEvent(e);
            const angle = this.getAngle(touch.clientX, touch.clientY);
            if (this.$hourInput.classList.contains('active')) {
                this.updateRotationAndValue(this.$hourInput, angle, 30, this.$numb1);
            } else if (this.$minuteInput.classList.contains('active')) {
                this.updateRotationAndValue(this.$minuteInput, angle, 6, this.$nume3);
                document.querySelector(".iconCircl").classList.remove('highlighted');
                this.$spans.forEach(span => {
                    if (span.innerText === this.$nume3.value) {
                        document.querySelector(".iconCircl").classList.add('highlighted');
                    }
                });
            }
        }
    },

    handleEnd: function () {
        this.isDragging = false;
    },

    handleNumberTimeClick: function (e) {
        const touch = this.getTouchEvent(e);
        const angle = this.getAngle(touch.clientX, touch.clientY);
        if (this.$hourInput.classList.contains('active')) {
            this.updateRotationAndValue(this.$hourInput, angle, 30, this.$numb1);
        } else if (this.$minuteInput.classList.contains('active')) {
            this.updateRotationAndValue(this.$minuteInput, angle, 6, this.$nume3);
            document.querySelector(".iconCircl").classList.remove('highlighted');
            this.$spans.forEach(span => {
                if (span.innerText === this.$nume3.value) {
                    document.querySelector(".iconCircl").classList.add('highlighted');
                }
            });
        }
    },

    activateInput: function (e) {
        if (!$(e.currentTarget).parent().hasClass('active')) {
            $(e.currentTarget).parent().addClass('active').siblings().removeClass('active');
            $('.numb1').removeClass('timeFieldActi');
            $(e.currentTarget).addClass('timeFieldActi');
            document.querySelector('.joiLine').style.transform = 'rotate(0deg)';
            this.currentAngle = 0;

            $(".numberTime span").each(function () {
                let currentValue = parseInt($(this).text(), 10);
                if ($(".minuteSec").hasClass("active")) {
                    currentValue = (currentValue * 5) % 60;
                } else {
                    currentValue = Math.floor(currentValue / 5) % 60;
                    if (currentValue === 0) {
                        currentValue = 12;
                    }
                }
                $(this).text(currentValue.toString().padStart(2, '0'));
            });
        }
    },

    getTouchEvent: function (event) {
        return event.touches ? event.touches[0] : event;
    },

    getAngle: function (x, y) {
        const rect = this.$numberTime.getBoundingClientRect();
        const centerX = rect.left + rect.width / 2;
        const centerY = rect.top + rect.height / 2;
        const clickX = x - centerX;
        const clickY = y - centerY;
        return (Math.atan2(clickY, clickX) * (180 / Math.PI) + 90 + 360) % 360;
    },

    roundToNearest: function (angle, increment) {
        return Math.round(angle / increment) * increment;
    },

    updateRotationAndValue: function (element, angle, increment, valueField) {
        angle = this.roundToNearest(angle, increment);
        this.currentAngle = angle;
        document.querySelector('.joiLine').style.transform = `rotate(${angle}deg)`;
        let selectedNumber = angle / increment;
    
        // If hour is being set and the angle is 0 or 360, set it to 12
        if (increment === 30 && (this.currentAngle === 360 || this.currentAngle === 0)) {
            selectedNumber = 12;
        }
    
        // If minute is being set and the angle is 0 or 360, set it to 00
        if (increment === 6 && (this.currentAngle === 360 || this.currentAngle === 0)) {
            selectedNumber = 0;
        }
    
        valueField.value = selectedNumber.toString().padStart(2, '0');
    },

    setRotationAngle: function (hours, period, type) {
        let hourInt = parseInt(hours, 10);
        let angle;
    
        if (period === 'PM' && hourInt !== 12) {
            hourInt += 12; // Convert PM hours to 24-hour format
        } else if (period === 'AM' && hourInt === 12) {
            hourInt = 0; // Midnight case
        }
    
        // Calculate rotation angle based on type
        if (type === 'hour') {
            angle = (hourInt % 12) * 30; // 360 degrees / 12 hours = 30 degrees per hour
        } else if (type === 'min') {
            angle = hourInt * 6; // 360 degrees / 60 minutes = 6 degrees per minute
        }

        document.querySelector('.joiLine').style.transform = `rotate(${angle}deg)`;
    },
    
    initializePicker: function () {
        this.$body.on('click', '.hourSec, .minuteSec', function (e) {
            if ($(e.currentTarget).hasClass('hourSec')) {
                this.setRotationAngle(this.$numb1.value, $('.morEve.morEve_act').text(), 'hour');
            } else if ($(e.currentTarget).hasClass('minuteSec')) {
                this.setRotationAngle(this.$nume3.value, $('.morEve.morEve_act').text(), 'min');
            }
        }.bind(this));
    }
    
};

$(document).ready(function () {
    TimePicker.init();
});
