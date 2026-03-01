<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="theme-color" content="#059669"/>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="apple-touch-icon" href="{{ asset('images/icon.png') }}">
  <link rel="manifest" href="{{ asset('/manifest.json') }}">
  <title>Status CS</title>
  <link rel="stylesheet" href="{{ asset('css/styles17.css') }}" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <style>
    body { background: #f5f7fa; }
    .header-page { 
      background: white; 
      padding: 1rem; 
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 1rem;
      box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    .header-page a { 
      color: #059669; 
      font-size: 1.5rem; 
      text-decoration: none;
    }
    .header-page h1 {
      flex: 1;
      font-size: 1.25rem;
      font-weight: 700;
      color: #2d3748;
      margin: 0;
    }
    .filter-section {
      background: white;
      padding: 1rem;
      border-radius: 12px;
      margin-bottom: 1rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .filter-section h3 {
      font-size: 1rem;
      font-weight: 600;
      color: #2d3748;
      margin-bottom: 0.75rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .filter-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.75rem;
      margin-bottom: 0.75rem;
    }
    .filter-grid select,
    .filter-grid input {
      padding: 0.625rem;
      border: 1px solid #e2e8f0;
      border-radius: 6px;
      font-size: 0.875rem;
      background: white;
    }
    .date-range-picker {
      position: relative;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.75rem;
      border: 2px solid #d1d5db;
      border-radius: 10px;
      background: white;
      cursor: pointer;
      margin-bottom: 0.75rem;
      transition: all 0.2s;
    }
    .date-range-picker:hover {
      border-color: #059669;
    }
    .date-range-picker i.bi-calendar-range {
      color: #059669;
      font-size: 1.1rem;
    }
    .date-range-picker input[type="text"] {
      flex: 1;
      border: none;
      background: transparent;
      padding: 0;
      cursor: pointer;
      font-size: 0.95rem;
      font-weight: 500;
      color: #1f2937;
    }
    .date-range-picker input[type="text"]::placeholder {
      color: #9ca3af;
    }
    .date-modal {
      display: none;
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 10000;
      animation: fadeIn 0.2s ease;
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    .date-modal.active {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }
    .date-modal-overlay {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(0,0,0,0.4);
    }
    .date-modal-content {
      position: relative;
      background: white;
      border-radius: 16px;
      max-width: 420px;
      width: 95%;
      max-height: 85vh;
      overflow: hidden;
      box-shadow: 0 20px 60px rgba(0,0,0,0.15);
      animation: slideIn 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    @keyframes slideIn {
      from { transform: scale(0.95); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }
    .date-modal-header {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      padding: 1rem 1rem;
      border-bottom: 1px solid #e5e7eb;
      background: #f9fafb;
    }
    .date-modal-header input {
      flex: 1;
      border: none;
      border-radius: 6px;
      padding: 0.5rem 0.75rem;
      font-size: 0.875rem;
      font-weight: 600;
      background: white;
      cursor: pointer;
      color: #1f2937;
    }
    .date-modal-header button {
      background: none;
      border: none;
      color: #9ca3af;
      font-size: 1.25rem;
      cursor: pointer;
      padding: 0.375rem;
      border-radius: 6px;
      transition: all 0.2s;
    }
    .date-modal-header button:hover {
      background: #f3f4f6;
      color: #6b7280;
    }
    .date-picker-container {
      display: flex;
      flex-direction: column;
    }
    .quick-filters {
      display: flex;
      gap: 0.5rem;
      padding: 0.875rem 1rem;
      background: white;
      border-bottom: 1px solid #e5e7eb;
      overflow-x: auto;
      -webkit-overflow-scrolling: touch;
      scrollbar-width: none;
    }
    .quick-filters::-webkit-scrollbar {
      display: none;
    }
    .quick-filters button {
      padding: 0.5rem 0.875rem;
      border: 1px solid #d1d5db;
      background: white;
      border-radius: 20px;
      font-size: 0.75rem;
      white-space: nowrap;
      color: #4b5563;
      cursor: pointer;
      transition: all 0.15s;
      font-weight: 600;
      flex-shrink: 0;
    }
    .quick-filters button:hover {
      background: #f9fafb;
      border-color: #059669;
      color: #059669;
    }
    .quick-filters button.active {
      background: #059669;
      color: white;
      border-color: #059669;
    }
    .reset-btn {
      color: #ef4444 !important;
      border-color: #fecaca !important;
    }
    .reset-btn:hover {
      background: #fef2f2 !important;
      border-color: #ef4444 !important;
    }
    .calendar-container {
      flex: 1;
      padding: 1rem;
    }
    .calendar-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 0.75rem;
    }
    .calendar-header span {
      font-size: 0.875rem;
      font-weight: 700;
      color: #1f2937;
    }
    .nav-btn {
      background: none;
      border: none;
      color: #6b7280;
      font-size: 1.25rem;
      cursor: pointer;
      padding: 0.375rem;
      border-radius: 6px;
      transition: all 0.2s;
    }
    .nav-btn:hover {
      background: #f3f4f6;
      color: #1f2937;
    }
    .calendar-grid {
      display: grid;
      grid-template-columns: repeat(7, 1fr);
      gap: 2px;
    }
    .day-header {
      text-align: center;
      font-size: 0.7rem;
      font-weight: 700;
      color: #6b7280;
      padding: 0.625rem 0 0.375rem 0;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .calendar-day {
      aspect-ratio: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 6px;
      font-size: 0.875rem;
      cursor: pointer;
      transition: all 0.15s;
      color: #1f2937;
      font-weight: 500;
      min-height: 40px;
    }
    .calendar-day:hover:not(.other-month) {
      background: #f3f4f6;
    }
    .calendar-day.other-month {
      color: #d1d5db;
      cursor: default;
    }
    .calendar-day.today {
      background: #059669;
      color: white;
      font-weight: 700;
      box-shadow: 0 0 0 1px #059669;
    }
    .calendar-day.selected {
      background: #d1fae5;
      color: #059669;
      font-weight: 600;
    }
    .calendar-day.in-range {
      background: #d1fae5;
      color: #047857;
      border-radius: 0;
    }
    .calendar-day.range-start {
      background: #059669;
      color: white;
      font-weight: 700;
      border-radius: 6px 0 0 6px;
    }
    .calendar-day.range-end {
      background: #059669;
      color: white;
      font-weight: 700;
      border-radius: 0 6px 6px 0;
    }
    .calendar-day.range-start.range-end {
      border-radius: 6px;
    }
    .calendar-day.range-start:only-child {
      border-radius: 6px;
    }
    @media (max-width: 640px) {
      .date-modal-content {
        max-width: 100%;
        max-height: 100%;
        border-radius: 16px 16px 0 0;
        margin-top: auto;
      }
      .calendar-day {
        font-size: 0.75rem;
        min-height: 32px;
      }
      .day-header {
        font-size: 0.625rem;
      }
    }
    .btn-filter {
      width: 100%;
      background: #059669;
      color: white;
      padding: 0.625rem;
      border: none;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
      font-size: 0.875rem;
    }
    .cs-card {
      background: white;
      padding: 1rem;
      border-radius: 12px;
      margin-bottom: 1rem;
      box-shadow: 0 2px 8px rgba(0,0,0,0.06);
      border-left: 4px solid #059669;
    }
    .cs-card.selesai {
      border-left-color: #94a3b8;
      opacity: 0.8;
    }
    .cs-card-header {
      display: flex;
      justify-content: space-between;
      align-items: start;
      margin-bottom: 0.75rem;
    }
    .cs-name {
      font-size: 1.1rem;
      font-weight: 700;
      color: #2d3748;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    .status-badge {
      padding: 0.375rem 0.75rem;
      border-radius: 6px;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
    }
    .status-badge.diblokir {
      background: #fee2e2;
      color: #991b1b;
    }
    .status-badge.selesai {
      background: #d1fae5;
      color: #065f46;
    }
    .cs-info {
      margin-bottom: 0.75rem;
    }
    .cs-info-item {
      display: flex;
      align-items: start;
      gap: 0.5rem;
      font-size: 0.875rem;
      color: #64748b;
      margin-bottom: 0.375rem;
    }
    .cs-info-item i {
      color: #059669;
      margin-top: 0.125rem;
    }
    .cs-actions {
      display: flex;
      gap: 0.5rem;
      margin-top: 1rem;
      padding-top: 1rem;
      border-top: 1px solid #e2e8f0;
    }
    .btn-action {
      flex: 1;
      padding: 0.625rem;
      border: none;
      border-radius: 6px;
      font-size: 0.875rem;
      font-weight: 600;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.375rem;
      transition: all 0.2s;
    }
    .btn-complete {
      background: #d1fae5;
      color: #065f46;
    }
    .btn-complete:hover {
      background: #a7f3d0;
    }
    .btn-delete {
      background: #fee2e2;
      color: #991b1b;
    }
    .btn-delete:hover {
      background: #fecaca;
    }
    .empty-state {
      text-align: center;
      padding: 3rem 1rem;
      color: #94a3b8;
    }
    .empty-state i {
      font-size: 4rem;
      margin-bottom: 1rem;
      opacity: 0.5;
    }
    .alert {
      padding: 1rem;
      border-radius: 8px;
      margin-bottom: 1rem;
      display: flex;
      align-items: center;
      gap: 0.75rem;
    }
    .alert-success {
      background: #d1fae5;
      color: #065f46;
      border: 1px solid #86efac;
    }
  </style>
</head>
<body>
  <div class="app-container" style="max-width: 600px;">
    <div class="header-page">
      <a href="{{ url('/') }}"><i class="bi bi-arrow-left"></i></a>
      <h1><i class="bi bi-person-check"></i> Status CS</h1>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
      <i class="bi bi-check-circle-fill"></i>
      <span>{{ session('success') }}</span>
    </div>
    @endif

    <!-- Filter Section -->
    <div class="filter-section">
      <h3><i class="bi bi-funnel"></i> Filter</h3>
      <form method="GET" action="{{ route('status-cs') }}" id="filterForm">
        <!-- Date Range Picker -->
        <div class="date-range-picker" onclick="openDateModal()">
          <i class="bi bi-calendar-range"></i>
          <input type="text" id="dateRangePicker" placeholder="Pilih periode tanggal..." readonly>
          <input type="hidden" name="tanggal_dari" id="tanggalDari" value="{{ request('tanggal_dari') }}">
          <input type="hidden" name="tanggal_sampai" id="tanggalSampai" value="{{ request('tanggal_sampai') }}">
          <i class="bi bi-chevron-down" style="color: #94a3b8; font-size: 0.875rem;"></i>
        </div>

        <div class="filter-grid">
          <select name="status">
            <option value="">Semua Status</option>
            <option value="Diblokir" {{ request('status') == 'Diblokir' ? 'selected' : '' }}>Diblokir</option>
            <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
          </select>

          <select name="nama_cs">
            <option value="">Semua CS</option>
            @foreach($csList as $cs)
              <option value="{{ $cs }}" {{ request('nama_cs') == $cs ? 'selected' : '' }}>{{ $cs }}</option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="btn-filter">
          <i class="bi bi-search"></i> Terapkan Filter
        </button>
      </form>
    </div>

    <!-- Date Range Modal -->
    <div class="date-modal" id="dateModal">
      <div class="date-modal-overlay" onclick="closeDateModal()"></div>
      <div class="date-modal-content">
        <div class="date-modal-header">
          <input type="text" id="displayRange" readonly placeholder="Pilih range tanggal">
          <button type="button" onclick="closeDateModal()">
            <i class="bi bi-x-lg"></i>
          </button>
        </div>
        
        <div class="date-picker-container">
          <!-- Quick Filters Sidebar -->
          <div class="quick-filters">
            <button type="button" onclick="setQuickFilter('today')">Hari Ini</button>
            <button type="button" onclick="setQuickFilter('yesterday')">Kemarin</button>
            <button type="button" onclick="setQuickFilter('week')">7 Hari</button>
            <button type="button" onclick="setQuickFilter('month')">30 Hari</button>
            <button type="button" onclick="setQuickFilter('quarter')">90 Hari</button>
            <button type="button" class="reset-btn" onclick="resetDateRange()">
              <i class="bi bi-arrow-clockwise"></i> Reset
            </button>
          </div>

          <!-- Calendar -->
          <div class="calendar-container">
            <div class="calendar-header">
              <button type="button" onclick="prevMonth()" class="nav-btn">
                <i class="bi bi-chevron-left"></i>
              </button>
              <span id="currentMonth">January 2023</span>
              <button type="button" onclick="nextMonth()" class="nav-btn">
                <i class="bi bi-chevron-right"></i>
              </button>
            </div>
            <div class="calendar-grid">
              <div class="day-header">Mo</div>
              <div class="day-header">Tu</div>
              <div class="day-header">We</div>
              <div class="day-header">Th</div>
              <div class="day-header">Fr</div>
              <div class="day-header">Sa</div>
              <div class="day-header">Su</div>
            </div>
            <div class="calendar-grid" id="calendarDays">
              <!-- Days will be rendered here by JavaScript -->
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- CS Cards -->
    @if($csBlocks->isEmpty())
      <div class="empty-state">
        <i class="bi bi-inbox"></i>
        <p>Belum ada data CS yang diblokir</p>
      </div>
    @else
      @foreach($csBlocks as $block)
        <div class="cs-card {{ strtolower($block->status) }}">
          <div class="cs-card-header">
            <div class="cs-name">
              <i class="bi bi-person-badge"></i>
              {{ $block->nama_cs }}
            </div>
            <span class="status-badge {{ strtolower($block->status) }}">
              {{ $block->status }}
            </span>
          </div>

          <div class="cs-info">
            <div class="cs-info-item">
              <i class="bi bi-calendar-event"></i>
              <span>{{ \Carbon\Carbon::parse($block->tanggal_blokir)->format('d F Y') }} • {{ $block->jam_blokir }}</span>
            </div>
            <div class="cs-info-item">
              <i class="bi bi-exclamation-triangle"></i>
              <span><strong>Alasan:</strong> {{ $block->alasan_blokir }}</span>
            </div>
            @if($block->catatan)
              <div class="cs-info-item">
                <i class="bi bi-chat-left-text"></i>
                <span><strong>Catatan:</strong> {{ $block->catatan }}</span>
              </div>
            @endif
            <div class="cs-info-item">
              <i class="bi bi-person-circle"></i>
              <span><strong>Dibuat oleh:</strong> {{ $block->created_by }} • {{ \Carbon\Carbon::parse($block->created_at)->format('d M Y H:i') }}</span>
            </div>
          </div>

          <div class="cs-actions">
            @if($block->status == 'Diblokir')
              <form action="{{ route('status-cs.update', $block->id) }}" method="POST" style="flex: 1;">
                @csrf
                @method('PUT')
                <button type="submit" class="btn-action btn-complete">
                  <i class="bi bi-check-circle"></i> Selesai
                </button>
              </form>
            @endif
            <form action="{{ route('status-cs.destroy', $block->id) }}" method="POST" 
                  onsubmit="return confirm('Yakin ingin menghapus data ini?')" 
                  style="flex: 1;">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn-action btn-delete">
                <i class="bi bi-trash"></i> Hapus
              </button>
            </form>
          </div>
        </div>
      @endforeach
    @endif
  </div>

  <script>
    let currentDate = new Date();
    let startDate = null;
    let endDate = null;
    let isSelectingRange = false;

    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
      const fromDate = document.getElementById('tanggalDari').value;
      const toDate = document.getElementById('tanggalSampai').value;
      
      if (fromDate && toDate) {
        startDate = new Date(fromDate);
        endDate = new Date(toDate);
        updateDisplays();
      }
      
      renderCalendar();
    });

    function openDateModal() {
      document.getElementById('dateModal').classList.add('active');
      renderCalendar();
    }

    function closeDateModal() {
      // Apply dates if selected
      if (startDate && endDate) {
        document.getElementById('tanggalDari').value = formatDateYMD(startDate);
        document.getElementById('tanggalSampai').value = formatDateYMD(endDate);
        document.getElementById('filterForm').submit();
      }
      document.getElementById('dateModal').classList.remove('active');
    }

    function prevMonth() {
      currentDate.setMonth(currentDate.getMonth() - 1);
      renderCalendar();
    }

    function nextMonth() {
      currentDate.setMonth(currentDate.getMonth() + 1);
      renderCalendar();
    }

    function renderCalendar() {
      const year = currentDate.getFullYear();
      const month = currentDate.getMonth();
      
      // Update header
      const months = ['January', 'February', 'March', 'April', 'May', 'June', 
                     'July', 'August', 'September', 'October', 'November', 'December'];
      document.getElementById('currentMonth').textContent = `${months[month]} ${year}`;
      
      // Get first day and days in month
      const firstDay = new Date(year, month, 1).getDay();
      const daysInMonth = new Date(year, month + 1, 0).getDate();
      const daysInPrevMonth = new Date(year, month, 0).getDate();
      
      const container = document.getElementById('calendarDays');
      container.innerHTML = '';
      
      // Adjust for Monday start (0 = Monday)
      const startDay = firstDay === 0 ? 6 : firstDay - 1;
      
      // Previous month days
      for (let i = startDay - 1; i >= 0; i--) {
        const day = daysInPrevMonth - i;
        const dayDiv = createDayElement(day, 'other-month', new Date(year, month - 1, day));
        container.appendChild(dayDiv);
      }
      
      // Current month days
      const today = new Date();
      for (let day = 1; day <= daysInMonth; day++) {
        const date = new Date(year, month, day);
        const isToday = date.toDateString() === today.toDateString();
        const dayDiv = createDayElement(day, isToday ? 'today' : '', date);
        container.appendChild(dayDiv);
      }
      
      // Next month days
      const totalCells = container.children.length;
      const remainingCells = 42 - totalCells; // 6 rows x 7 days
      for (let day = 1; day <= remainingCells; day++) {
        const dayDiv = createDayElement(day, 'other-month', new Date(year, month + 1, day));
        container.appendChild(dayDiv);
      }
    }

    function createDayElement(day, className, date) {
      const div = document.createElement('div');
      div.className = `calendar-day ${className}`;
      div.textContent = day;
      
      if (className.includes('other-month')) {
        div.onclick = () => selectDate(date);
        return div;
      }
      
      // Check if this is the selected start date (but no end date yet)
      if (startDate && !endDate && date.toDateString() === startDate.toDateString()) {
        div.classList.remove('today'); // Remove today class when selected
        div.classList.add('range-start');
      }
      
      // Check if in range
      if (startDate && endDate) {
        div.classList.remove('today'); // Remove today class when in range
        const dateTime = date.getTime();
        const startTime = startDate.getTime();
        const endTime = endDate.getTime();
        
        if (dateTime > startTime && dateTime < endTime) {
          div.classList.add('in-range');
        }
        if (date.toDateString() === startDate.toDateString()) {
          div.classList.add('range-start');
        }
        if (date.toDateString() === endDate.toDateString()) {
          div.classList.add('range-end');
        }
      }
      
      // Add hover preview when selecting range
      if (startDate && !endDate) {
        div.onmouseenter = () => previewRange(date);
        div.onmouseleave = () => clearPreview();
      }
      
      div.onclick = () => selectDate(date);
      return div;
    }

    function selectDate(date) {
      // Set time to midnight for consistent comparison
      const selectedDate = new Date(date.getFullYear(), date.getMonth(), date.getDate());
      
      if (!startDate || (startDate && endDate)) {
        // Start new range
        startDate = selectedDate;
        endDate = null;
        isSelectingRange = true;
      } else if (isSelectingRange) {
        // Complete range
        if (selectedDate.getTime() === startDate.getTime()) {
          // Same date clicked - single day range
          endDate = selectedDate;
        } else if (selectedDate < startDate) {
          endDate = startDate;
          startDate = selectedDate;
        } else {
          endDate = selectedDate;
        }
        isSelectingRange = false;
      }
      
      updateDisplays();
      renderCalendar();
    }

    function previewRange(hoverDate) {
      if (!startDate || endDate) return;
      
      const container = document.getElementById('calendarDays');
      const days = container.querySelectorAll('.calendar-day:not(.other-month)');
      
      days.forEach(dayEl => {
        const dayText = parseInt(dayEl.textContent);
        const year = currentDate.getFullYear();
        const month = currentDate.getMonth();
        const dayDate = new Date(year, month, dayText);
        
        const dayTime = dayDate.getTime();
        const startTime = startDate.getTime();
        const hoverTime = hoverDate.getTime();
        
        if (hoverTime > startTime) {
          if (dayTime > startTime && dayTime < hoverTime) {
            dayEl.classList.add('in-range');
          }
          if (dayTime === hoverTime) {
            dayEl.classList.add('range-end');
          }
        } else if (hoverTime < startTime) {
          if (dayTime < startTime && dayTime > hoverTime) {
            dayEl.classList.add('in-range');
          }
          if (dayTime === hoverTime) {
            dayEl.classList.add('range-start');
          }
        }
      });
    }

    function clearPreview() {
      if (!startDate || endDate) return;
      
      const container = document.getElementById('calendarDays');
      const days = container.querySelectorAll('.calendar-day');
      
      days.forEach(dayEl => {
        if (!dayEl.classList.contains('other-month')) {
          dayEl.classList.remove('in-range');
          // Keep range-start only on the actual startDate
          const dayText = parseInt(dayEl.textContent);
          const year = currentDate.getFullYear();
          const month = currentDate.getMonth();
          const dayDate = new Date(year, month, dayText);
          
          if (dayDate.toDateString() !== startDate.toDateString()) {
            dayEl.classList.remove('range-start', 'range-end');
          }
        }
      });
    }

    function updateDisplays() {
      if (startDate && endDate) {
        const display = `${formatDateDMY(startDate)} - ${formatDateDMY(endDate)}`;
        document.getElementById('dateRangePicker').value = display;
        document.getElementById('displayRange').value = display;
      }
    }

    function formatDateDMY(date) {
      const day = date.getDate();
      const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
      const month = months[date.getMonth()];
      const year = date.getFullYear().toString().slice(-2);
      return `${day} ${month} ${year}`;
    }

    function formatDateYMD(date) {
      const year = date.getFullYear();
      const month = String(date.getMonth() + 1).padStart(2, '0');
      const day = String(date.getDate()).padStart(2, '0');
      return `${year}-${month}-${day}`;
    }

    function setQuickFilter(type) {
      const today = new Date();
      today.setHours(0, 0, 0, 0);
      
      switch(type) {
        case 'today':
          startDate = new Date(today);
          endDate = new Date(today);
          break;
        case 'yesterday':
          const yesterday = new Date(today);
          yesterday.setDate(yesterday.getDate() - 1);
          startDate = new Date(yesterday);
          endDate = new Date(yesterday);
          break;
        case 'week':
          const weekAgo = new Date(today);
          weekAgo.setDate(weekAgo.getDate() - 7);
          startDate = new Date(weekAgo);
          endDate = new Date(today);
          break;
        case 'month':
          const monthAgo = new Date(today);
          monthAgo.setMonth(monthAgo.getMonth() - 1);
          startDate = new Date(monthAgo);
          endDate = new Date(today);
          break;
        case 'quarter':
          const quarterAgo = new Date(today);
          quarterAgo.setMonth(quarterAgo.getMonth() - 3);
          startDate = new Date(quarterAgo);
          endDate = new Date(today);
          break;
      }
      
      // Set current date to start date's month for calendar display
      currentDate = new Date(startDate);
      updateDisplays();
      renderCalendar();
    }

    function resetDateRange() {
      startDate = null;
      endDate = null;
      document.getElementById('dateRangePicker').value = '';
      document.getElementById('displayRange').value = '';
      document.getElementById('tanggalDari').value = '';
      document.getElementById('tanggalSampai').value = '';
      renderCalendar();
    }

    // Close on ESC
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeDateModal();
      }
    });
  </script>
</body>
</html>
