<style>
.notification_box {
    position: absolute;
    max-width: 560px;
    height: fit-content;
    border-radius: 7px;
    overflow: hidden;
    box-shadow: rgba(149, 157, 165, 0.2) 0px 8px 24px;
    padding: 10px 15px;
    opacity: 0;
    transform: scale(0.7) translateY(-100px) translateX(-50%);
    transform-origin: center center;
    transition: transform 0.5s cubic-bezier(0.2, 0.8, 0.2, 1), opacity 0.3s ease-out;
    pointer-events: none;
    left: 50%;
    background: #fff;
}
.notification_box.active {
    opacity: 1;
    transform: scale(1) translateY(20px) translateX(-50%);
    pointer-events: auto;
    z-index: 999;
}
.notification_box_inner{
    display: flex;
    align-items: start;
    justify-content: space-between;
}
.nbi_left{
    display: flex;
    align-items: start;
    gap: 10px;
    flex: 1;
    padding-right: 1rem;
}
.nbi_left span i {
    font-size: 22px;
    margin-top: 5px;
    margin-right: 5px;
    transform: rotate(-15deg);
}
.nbi_left h5 {
    font-size: 18px;
    line-height: 1.1;
    font-weight: 600;
    margin-bottom: 3px;
}
.nbi_left p {
    font-size: 15px;
    line-height: 1.2;
    font-weight: 400;
    color: #585858 ;
}
.nbi_right a {
    font-size: 13px;
    display: inline-block;
    color: #000;
    font-weight: 500;
}
.nbi_right a:hover{
    color: #cb1414;
    text-decoration: underline;
}

@media (max-width:900px){
    .notification_box{
        width: calc(100% - 20px);
    }
}
</style>
<div class="notification_box">
    <div class="notification_box_inner">
        <div class="nbi_left">
            <span><i class="fa-solid fa-bell"></i></span>
            <div>
                <h5>Extended break Time</h5>
                <p class="message"></p>
            </div>
        </div>
        <div class="nbi_right">
            <a href="#" class="markAsRead">Close</a>
        </div>
    </div>
</div>