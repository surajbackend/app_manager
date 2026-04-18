<div class="overlayTimer">
    <div class="timePicker">
        <div>
            <span class="titlText">Select Time</span>
            <div class="timeCountSec">
                <div class="timeNumber">
                    <div class="hourSec active">
                        <input type="number" class="numb1 nume2 timeFieldActi"  
                            oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                            type = "number"
                            maxlength = "2" 
                            placeholder="12" readonly>
                        <p>Hour</p>
                    </div>
                    <span>:</span>
                    <div class="minuteSec">
                        <input type="number" class="numb1 nume3"  
                            oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);"
                            type = "number"
                            maxlength = "2" placeholder="00" readonly>
                        <p>Minute</p>
                    </div>
                </div>
                <div class="amPmSec">
                    <button class="morEve morEve_act">AM</button>
                    <button class="morEve">PM</button>
                </div>
            </div>
        </div>
        <div class="timeCircle">
            <div class="timepicker_dot"></div>
            <div class="joiLine">
                <div class="iconCircl highlighted"></div>
            </div>
            <div class="numberTime">
                <span>1</span>
                <span>2</span>
                <span>3</span>
                <span>4</span>
                <span>5</span>
                <span>6</span>
                <span>7</span>
                <span>8</span>
                <span>9</span>
                <span>10</span>
                <span>11</span>
                <span>12</span>
            </div>
        </div>
        <div class="seleBtns">
            <div class="switchBtn">
                <img class="switchBtn_clk" src="/assets/img/clockImg.png" alt="">
                <img class="switchBtn_key" src="/assets/img/clockImg.png" alt="">
            </div>
            <div>
                <button class="canceBtn">cancel</button>
                <button class="timeOkeBtn">ok</button>
            </div>
        </div>
    </div>
</div>

<script>
   function validateInput(selector, min, max) {
    document.querySelectorAll(selector).forEach(function(input) {
        input.addEventListener('input', function() {
        let value = parseInt(this.value);
        if (value < min || value > max) {
            this.value = '';
        }
        });
    });
    }

    validateInput('.nume2', 0, 12);
    validateInput('.nume3', 0, 59);

</script>