<div class="flex justify-around py-2 text-sm relative">

    <!-- Home -->
    <a href="{{ route('dashboard') }}" 
       onclick="vibrateOnClick(event)" 
       class="ripple-btn flex flex-col items-center relative {{ request()->routeIs('dashboard') ? 'text-indigo-600' : 'text-gray-500 dark:text-gray-300' }}">
        @if(request()->routeIs('dashboard'))
            <span class="absolute -top-2 w-8 h-1 bg-indigo-600 rounded-full"></span>
        @endif
        🏠 <span class="text-xs">Home</span>
    </a>

    <!-- Projects -->
    @can('view_project')
        <a href="{{ route('projects.index') }}" 
           onclick="vibrateOnClick(event)" 
           class="ripple-btn flex flex-col items-center relative {{ request()->routeIs('projects.*') ? 'text-indigo-600' : 'text-gray-500 dark:text-gray-300' }}">
            @if(request()->routeIs('projects.*'))
                <span class="absolute -top-2 w-8 h-1 bg-indigo-600 rounded-full"></span>
            @endif
            📁 <span class="text-xs">Projects</span>
        </a>
    @endcan

    <!-- Invoices -->
    @can('view_invoice')
        <a href="{{ route('invoices.index') }}" 
           onclick="vibrateOnClick(event)" 
           class="ripple-btn flex flex-col items-center relative {{ request()->routeIs('invoices.*') ? 'text-indigo-600' : 'text-gray-500 dark:text-gray-300' }}">
            @if(request()->routeIs('invoices.*'))
                <span class="absolute -top-2 w-8 h-1 bg-indigo-600 rounded-full"></span>
            @endif
            🧾 <span class="text-xs">Invoices</span>
        </a>
    @endcan

    <!-- Expenses -->
    @can('view_expense')
        <a href="{{ route('expenses.index') }}" 
           onclick="vibrateOnClick(event)" 
           class="ripple-btn flex flex-col items-center relative {{ request()->routeIs('expenses.*') ? 'text-indigo-600' : 'text-gray-500 dark:text-gray-300' }}">
            @if(request()->routeIs('expenses.*'))
                <span class="absolute -top-2 w-8 h-1 bg-indigo-600 rounded-full"></span>
            @endif
            📉 <span class="text-xs">Expenses</span>
        </a>
    @endcan

    <!-- Profile -->
    <a href="{{ route('profile.edit') }}" 
       onclick="vibrateOnClick(event)" 
       class="ripple-btn flex flex-col items-center relative {{ request()->routeIs('profile.edit') ? 'text-indigo-600' : 'text-gray-500 dark:text-gray-300' }}">
        @if(request()->routeIs('profile.edit'))
            <span class="absolute -top-2 w-8 h-1 bg-indigo-600 rounded-full"></span>
        @endif
        👤 <span class="text-xs">Profile</span>
    </a>
</div>
