@extends('layouts.business')

@section('title', 'Manage Availability')

@section('content')
<!-- SweetAlert2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<style>
    :root {
        --primary-color: #4f46e5;
        --border-color: #e5e7eb;
        --bg-light: #f9fafb;
        --text-dark: #111827;
        --text-light: #6b7280;
        --white: #ffffff;
        --danger-color: #ef4444;
    }
    .availability-wrapper {
        display: flex;
        gap: 2rem;
    }
    /* --- Left Side --- */
    .availability-card {
        flex: 2;
        background-color: var(--white);
        border: 1px solid var(--border-color);
        border-radius: 0.75rem;
        box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.05);
        overflow: hidden;
    }
    .day-row {
        display: flex;
        align-items: flex-start;
        padding: 1rem;
        border-bottom: 1px solid var(--border-color);
        opacity: 0.5;
        pointer-events: none;
    }
    .day-row.active {
        opacity: 1;
        pointer-events: auto;
    }
    .day-row:last-child { border-bottom: none; }
    .day-label {
        width: 70px;
        font-weight: 600;
        font-size: 0.9rem;
        color: var(--text-dark);
        padding-top: 0.5rem;
    }
    .day-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }
    .time-slot-group {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 10px;
    }
    .time-input {
        width: 120px;
        padding: 0.4rem 0.6rem;
        border: 1px solid var(--border-color);
        border-radius: 0.375rem;
        font-size: 0.85rem;
        text-align: center;
    }
    .action-btn {
        background: none;
        border: none;
        cursor: pointer;
        color: var(--text-light);
        font-size: 1rem;
    }
    .action-btn:hover { color: var(--primary-color); }
    .trash-btn:hover { color: var(--danger-color); }
    .unavailable-text {
        color: var(--text-light);
        font-weight: 500;
        font-size: 0.9rem;
    }

    /* --- Right Side (Copy Panel) --- */
    .copy-panel {
        flex: 1;
        background-color: var(--white);
        border: 1px solid var(--border-color);
        border-radius: 0.75rem;
        box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.05);
        height: fit-content;
    }
    .copy-panel-header {
        padding: 1rem;
        border-bottom: 1px solid var(--border-color);
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-dark);
    }
    .copy-panel-body {
        padding: 0.5rem 3rem;
        max-height: 300px;
        overflow-y: auto;
    }
    .form-check {
        padding: 0.4rem 0;
        font-size: 0.9rem;
        color: var(--text-dark);
    }
    .copy-panel-footer {
        padding: 1rem;
        border-top: 1px solid var(--border-color);
    }
    .btn-apply-copy {
        width: 100%;
        padding: 0.6rem;
        background-color: var(--text-dark);
        color: var(--white);
        border: none;
        border-radius: 0.375rem;
        font-weight: 500;
        cursor: pointer;
        font-size: 0.9rem;
    }

        .btn-active {
        background-color: #218838; /* Darker green */
        color: #fff;
        border: none;
    }

    .btn-active:hover {
        background-color: #1e7e34; /* Darker shade on hover */
    }

    .btn-blocked {
        background-color: #c82333; /* Darker red */
        color: #fff;
        border: none;
    }

    .btn-blocked:hover {
        background-color: #bd2130; /* Darker shade on hover */
    }

/* Row ko disabled dikhane ke liye */
.row-disabled {
    background: #f5f5f5;
    opacity: 0.7;
}

/* Active button green */
.btn-active {
    background-color: #198754 !important; /* dark green */
    color: #fff !important;
    border: none;
}

/* Blocked button red */
.btn-blocked {
    background-color: #dc3545 !important; /* dark red */
    color: #fff !important;
    border: none;
}

/* --- Responsive Design --- */
/* Desktop: day-row flex */
.day-row {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    padding: 1rem;
    border-bottom: 1px solid var(--border-color);
}

/* Day label + add button ek line me */
.day-label {
    font-weight: 600;
    font-size: 0.9rem;
    color: var(--text-dark);
}

/* Day actions ko right align karo */
.day-actions {
    margin-left: auto;
}
 #but2 {
        display: block; /* Mobile pe add button ko hide kar diya */
    }

     #but1 {
        display: none; /* Mobile pe add button ko hide kar diya */
    }


/* Mobile responsiveness */
@media (max-width: 768px) {
    .availability-wrapper {
        flex-direction: column; /* Copy panel upar aa jayega */
    }

    .copy-panel {
        order: -1;
        margin-bottom: 1rem;
    }

    .day-row {
        flex-direction: column;
        align-items: stretch;
    }

    .day-label {
        display: inline-block;
        margin-bottom: 0.3rem;
    }

    .day-actions {
        position: absolute;
        right: 1rem;
        top: 1rem;
    }

    .day-row {
        position: relative; /* taki add button absolute work kare */
    }

    .time-slot-group {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 8px;
    }

    .time-input {
        width: 45%;
    }

     .availability-card.mt-4 .p-3 {
        overflow-x: auto;
    }

    .availability-card.mt-4 table {
        min-width: 600px; /* taaki columns squeeze na ho */
    }
    #but2 {
        display: none; /* Mobile pe add button ko hide kar diya */
    }

     #but1 {
        display: block !important; /* Mobile pe add button ko hide kar diya */
    }

}



</style>

<div class="availability-wrapper">
    <!-- LEFT SIDE -->
    <div class="availability-card">
        <form id="scheduleForm" action="{{ route('business.time-slots.update') }}" method="POST">
            @csrf
            @php $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday']; @endphp

            <!-- 🔥 Slot Duration Select -->
           <div class="p-3 border-bottom">
    <label for="slot_duration" class="fw-bold me-2">⏱ Slot Duration:</label>
   <select name="slot_duration" id="slot_duration" class="form-select w-auto d-inline-block">
    <option value="5" {{ request('slot_duration') == 5 ? 'selected' : '' }}>5 Minutes</option>
    <option value="10" {{ request('slot_duration', 10) == 10 ? 'selected' : '' }}>10 Minutes</option>
    <option value="15" {{ request('slot_duration') == 15 ? 'selected' : '' }}>15 Minutes</option>
    <option value="20" {{ request('slot_duration') == 20 ? 'selected' : '' }}>20 Minutes</option>
    <option value="30" {{ request('slot_duration') == 30 ? 'selected' : '' }}>30 Minutes</option>
    <option value="60" {{ request('slot_duration') == 60 ? 'selected' : '' }}>60 Minutes</option>
    <option value="120" {{ request('slot_duration') == 120 ? 'selected' : '' }}>120 Minutes</option>
    <option value="180" {{ request('slot_duration') == 180 ? 'selected' : '' }}>180 Minutes</option>
</select>

</div>
            <!-- 🔥 End Slot Duration -->

            @foreach($days as $day)
                @php $slots = $weekly_schedule[$day] ?? collect(); @endphp
                <div class="day-row {{ $slots->isNotEmpty() ? 'active' : '' }}" data-day="{{ $day }}">
                    <div class="day-label">{{ ucfirst(substr($day, 0, 3)) }}.</div>

                    <div class="day-actions" id="but1" style="display:none;">
                        <button type="button" class="action-btn add-slot-btn"><i class="fas fa-plus"></i></button>
                    </div>

                    <div class="day-content">
                        <div class="time-slots-container">
                            @if($slots->isNotEmpty())
                                @foreach($slots as $index => $slot)
                                <div class="time-slot-group">
                                    <input type="time" name="schedule[{{ $day }}][{{ $index }}][start]" class="time-input" value="{{ \Carbon\Carbon::parse($slot->start_time)->format('H:i') }}">
                                    <span>-</span>
                                    <input type="time" name="schedule[{{ $day }}][{{ $index }}][end]" class="time-input" value="{{ \Carbon\Carbon::parse($slot->end_time)->format('H:i') }}">
                                    <button type="button" class="action-btn trash-btn"><i class="fas fa-trash-alt"></i></button>
                                </div>
                                @endforeach
                            @endif
                        </div>
                        <div class="unavailable-text">Unavailable</div>
                    </div>

                    <div class="day-actions" id="but2">
                        <button type="button" class="action-btn add-slot-btn"><i class="fas fa-plus"></i></button>
                    </div>
                </div>
            @endforeach
            <div class="form-group">
    <div class="g-recaptcha" data-sitekey="{{ env('RECAPTCHA_SITE_KEY') }}"></div>
    @if ($errors->has('g-recaptcha-response'))
        <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
    @endif
    @if ($errors->has('captcha'))
        <span class="text-danger">{{ $errors->first('captcha') }}</span>
    @endif
</div>

            <div class="p-3 border-top">
                <button type="submit" class="btn btn-primary w-100">Save Schedule</button>
            </div>
        </form>
    </div>

    <!-- RIGHT SIDE -->
    <div class="copy-panel">
        <div class="copy-panel-header">Enable & Copy hours to...</div>
        <div class="copy-panel-body">
            @foreach($days as $d)
            <div class="form-check">
                <input class="form-check-input" type="checkbox" value="{{ $d }}" id="copy-{{ $d }}">
                <label class="form-check-label" for="copy-{{ $d }}">{{ ucfirst($d) }}</label>
            </div>
            @endforeach
        </div>
        <div class="copy-panel-footer">
            <button type="button" class="btn-apply-copy">Apply</button>
        </div>
    </div>
</div>

<div class="availability-card mt-4">
    <div class="p-3 border-bottom">
        <h5 class="mb-0">📅 Current Weekly Schedule</h5>
    </div>
    <div class="p-3">
        <table class="table table-bordered text-center align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 120px;">Day</th>
                    <th>Available Slots</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
          @foreach($days as $day)
    @php 
        $slots = $weekly_schedule[$day] ?? collect(); 
        $allBlocked = $slots->isNotEmpty() && $slots->every(fn($s) => $s->status == 0);
    @endphp

                <tr class="{{ $allBlocked ? 'row-disabled' : '' }}">
                    <td><strong>{{ ucfirst($day) }}</strong></td>
                    <td>
                        @if($slots->isNotEmpty())
                            @foreach($slots as $slot)
                                <!-- 🔥 Duration show karne ke liye -->
                                <span class="badge {{ $slot->status == '1' ? 'bg-info' : 'bg-danger' }} me-2 mb-2">
                                    {{ \Carbon\Carbon::parse($slot->start_time)->format('h:i A') }} - 
                                    {{ \Carbon\Carbon::parse($slot->end_time)->format('h:i A') }}
                                    <small>({{ $slot->slot_duration ?? 10 }}m)</small>
                                </span>
                            @endforeach
                        @else
                            <span class="text-muted row-disabled">OFF</span>
                        @endif
                    </td>
                    <td>
                        @if($slots->isNotEmpty())
                            @foreach($slots as $slot)
                                <button class="toggle-status-btn btn mb-2 btn-sm 
                                    {{ $slot->status == '1' ? 'btn-active' : 'btn-blocked' }}"
                                    data-id="{{ $slot->id }}">
                                    {{ $slot->status == '1' ? 'Active' : 'Blocked' }}
                                </button>
                            @endforeach
                        @else
                            <span class="text-muted row-disabled">OFF</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    // Add slot
    document.body.addEventListener("click", function (e) {
        if (e.target.closest(".add-slot-btn")) {
            let dayRow = e.target.closest(".day-row");
            if (!dayRow.classList.contains("active")) return;

            let container = dayRow.querySelector(".time-slots-container");
            let day = dayRow.getAttribute("data-day");
            let index = container.querySelectorAll(".time-slot-group").length;

            let newSlot = document.createElement("div");
            newSlot.classList.add("time-slot-group");
            newSlot.innerHTML = `
                <input type="time" name="schedule[${day}][${index}][start]" class="time-input">
                <span>-</span>
                <input type="time" name="schedule[${day}][${index}][end]" class="time-input">
                <button type="button" class="action-btn trash-btn"><i class="fas fa-trash-alt"></i></button>
            `;
            container.appendChild(newSlot);
            toggleUnavailableText(dayRow);
        }
    });

    // Remove slot
    document.body.addEventListener("click", function (e) {
        if (e.target.closest(".trash-btn")) {
            let slotGroup = e.target.closest(".time-slot-group");
            let dayRow = e.target.closest(".day-row");
            slotGroup.remove();
            toggleUnavailableText(dayRow);
        }
    });

    // Apply button → enable selected days
// Apply button → enable/disable selected days
document.querySelector(".btn-apply-copy").addEventListener("click", function () {
    document.querySelectorAll(".form-check-input").forEach(chk => {
        let day = chk.value;
        let row = document.querySelector(`.day-row[data-day="${day}"]`);

        if (chk.checked) {
            // Enable
            row.classList.add("active");
        } else {
            // Disable (remove active + clear slots)
            row.classList.remove("active");
            row.querySelector(".time-slots-container").innerHTML = "";
        }
        toggleUnavailableText(row);
    });

    Swal.fire({
        icon: "success",
        title: "Success",
        text: "Days updated successfully!",
        confirmButtonColor: "#4f46e5"
    });
});


    function toggleUnavailableText(dayRow) {
        let container = dayRow.querySelector(".time-slots-container");
        let slots = container.querySelectorAll(".time-slot-group");
        let unavailableText = dayRow.querySelector(".unavailable-text");
        unavailableText.style.display = slots.length === 0 ? "block" : "none";
    }

    document.querySelectorAll(".day-row").forEach(row => {
    toggleUnavailableText(row);
    let day = row.getAttribute("data-day");
    let chk = document.querySelector(`#copy-${day}`);
    if (row.classList.contains("active") && chk) {
        chk.checked = true;
    }
});

    // On page load
    document.querySelectorAll(".day-row").forEach(row => toggleUnavailableText(row));

    // Handle form submit with AJAX
    document.getElementById("scheduleForm").addEventListener("submit", function(e){
        e.preventDefault();
        let formData = new FormData(this);

        fetch(this.action, {
            method: "POST",
            headers: { "X-CSRF-TOKEN": document.querySelector("[name=_token]").value },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if(data.success){
                Swal.fire({
                    icon: "success",
                    title: "Success",
                    text: "Schedule updated successfully!",
                    confirmButtonColor: "#4f46e5"
                });

                // force active days checked
                document.querySelectorAll(".form-check-input").forEach(chk => {
                    let day = chk.value;
                    let row = document.querySelector(`.day-row[data-day="${day}"]`);
                    if (row && row.classList.contains("active")) {
                        chk.checked = true;
                    }
                });
                
            } else {
                Swal.fire({ icon: "error", title: "Error", text: data.msg || "Something went wrong!" });
            }
        })
        .catch(() => {
            Swal.fire({ icon: "error", title: "Error", text: "Captcha verification failed. Please try again" });
        });
    });
});
</script>

<script>
document.querySelectorAll('.toggle-status-btn').forEach(btn => {
    btn.addEventListener('click', function () {
        let id = this.dataset.id;
        let button = this;

        fetch(`/business/availability/status-toggle/${id}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(res => res.json())
        .then(data => {
            if(data.success){
                button.textContent = data.status;
                button.style.color = data.status === "Active" ? "green" : "red";

                // swal popup
                Swal.fire({
                    title: "Success!",
                    text: "Status has been updated to " + data.status,
                    icon: "success",
                    confirmButtonText: "OK"
                }).then(() => {
                    // refresh page after ok
                    location.reload();
                });
            } else {
                Swal.fire({
                    title: "Error!",
                    text: "Something went wrong!",
                    icon: "error",
                    confirmButtonText: "OK"
                });
            }
        })
        .catch(() => {
            Swal.fire({
                title: "Error!",
                text: "Request failed. Please try again.",
                icon: "error",
                confirmButtonText: "OK"
            });
        });
    });
});
</script>


@endsection
