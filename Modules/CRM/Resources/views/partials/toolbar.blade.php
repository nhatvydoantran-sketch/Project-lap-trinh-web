<div class="toolbar">
    <!-- Khu vực bên trái -->
    <div class="toolbar-left">
        <button type="button" class="btn-new" data-preview @disabled(!auth()->user()->canAny(['crm.leads.create', 'crm.activities.create']))>New</button>
        <div class="dropdown">
            <button type="button" class="btn-generate" aria-expanded="false"> Generate ▼ </button>
            <div class="dropdown-menu">
                <button type="button" class="dropdown-item" data-preview @disabled(!auth()->user()->can('crm.leads.create'))> New Lead </button>
                <button type="button" class="dropdown-item" disabled title="Chưa có quyền riêng trong bảng phân quyền CRM"> New Opportunity </button>
                <button type="button"
        class="dropdown-item"
        @disabled(!auth()->user()->can('crm.activities.create') || !auth()->user()->can('crm.activities.view'))
        onclick="window.location.href='{{ route('crm.activities.create') }}'">
    New Activity
</button>
            </div>
        </div>
    </div>
    <!-- Thanh tìm kiếm -->
    <div class="toolbar-center">
        <div class="search-box">
            <i class="fa-solid fa-magnifying-glass search-icon"
            aria-hidden="true"></i>
            <input type="search" aria-label="Tìm kiếm"
            class="search-input"
            placeholder="Search...">
        </div>
    </div>
    <!-- bên phải:Kanban, list, calendar,chart -->
    <div class="toolbar-right">
        <button type="button" class="view-btn active-view">Kanban</button>
        @if(request()->routeIs('crm.activities.*'))

    <button type="button"
            class="view-btn"
            onclick="window.location.href='{{ route('crm.activities.index') }}'">
        List
    </button>

@else

    <button type="button" class="view-btn">List</button>

@endif
        <button type="button"
        class="view-btn"
        @disabled(!auth()->user()->can('crm.activities.view'))
        onclick="window.location.href='{{ route('crm.activities.calendar') }}'">
    Calendar
</button>
        <button type="button" class="view-btn">Chart</button>
        <select class="team-filter" aria-label="Lọc theo nhóm">
            <option value="all">All</option>
            <option value="sales" @disabled(!auth()->user()->canAny(['crm.leads.view', 'crm.opportunities.view']))>Sales</option>
            <option value="care" @disabled(!auth()->user()->can('crm.activities.view'))>Customer Care</option>
        </select>
    </div>
</div>
