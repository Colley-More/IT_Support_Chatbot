<aside class="w-72 bg-blue-900 text-white flex flex-col shadow-xl">

    <!-- Logo -->

    <div class="p-6 border-b border-blue-800 flex justify-center">

        <img src="{{ asset('images/Aimsoft_logo.png') }}"
             alt="AIMSOFT Logo"
             class="h-14 w-auto"/>

    </div>

    <!-- Navigation -->

    <nav class="flex-1 mt-4">

        <!-- Dashboard -->

        <a href="{{ route('admin.dashboard') }}"
           class="flex items-center px-6 py-3 hover:bg-blue-800
           {{ request()->routeIs('admin.dashboard') ? 'bg-red-600' : '' }}">

            <i class="fas fa-chart-line w-6"></i>

            <span>Dashboard</span>

        </a>

        <!-- User Management -->

        <a href="{{ route('admin.users.index') }}"
           class="flex items-center px-6 py-3 hover:bg-blue-800
           {{ request()->routeIs('admin.users.*') ? 'bg-red-600' : '' }}">

            <i class="fas fa-users w-6"></i>

            <span>User Management</span>

        </a>

        <!-- Knowledge Base -->

        <a href="{{ route('admin.knowledge-base.index') }}"
           class="flex items-center px-6 py-3 hover:bg-blue-800
           {{ request()->routeIs('admin.knowledge-base.*') ? 'bg-red-600' : '' }}">

            <i class="fas fa-book w-6"></i>

            <span>Knowledge Base</span>

        </a>

        <!-- Categories -->

        <a href="{{ route('admin.knowledge-base-categories.index') }}"
           class="flex items-center px-6 py-3 hover:bg-blue-800
           {{ request()->routeIs('admin.knowledge-base-categories.*') ? 'bg-red-600' : '' }}">

            <i class="fas fa-folder-open w-6"></i>

            <span>Categories</span>

        </a>

        <!-- FAQ Management -->

        <a href="{{ route('admin.faqs.index') }}"
           class="flex items-center px-6 py-3 hover:bg-blue-800
           {{ request()->routeIs('admin.faqs.*') ? 'bg-red-600' : '' }}">

            <i class="fas fa-question-circle w-6"></i>

            <span>FAQ Management</span>

        </a>

        <!-- FAQ Categories -->

        <a href="{{ route('admin.faq-categories.index') }}"
           class="flex items-center px-6 py-3 hover:bg-blue-800
           {{ request()->routeIs('admin.faq-categories.*') ? 'bg-red-600' : '' }}">

            <i class="fas fa-tags w-6"></i>

            <span>FAQ Categories</span>

        </a>

        <!-- AI Chatbot -->

        <a href="{{ route('admin.chatbot.index') }}"
             class="flex items-center px-6 py-3 hover:bg-blue-800
                {{ request()->routeIs('admin.chatbot.*') ? 'bg-red-600' : '' }}">

                   <i class="fas fa-robot w-6"></i>

              <span>AI Chatbot</span>

       </a>

        <!-- Ticket Management -->
        <li>
            <a href="{{route('admin.tickets.index')}}"
            class="flex items-center px-6 py-3 rounded-lg hover:blue-800">
            <i class="fas fa-ticket-alt w-6"></i>
                <span class="ml-3">
                    Ticket Management
                </span>
            </a>
            </li>

                 <!-- Ticket Categories -->
           <a href="{{ route('admin.ticket-categories.index') }}"
                class="flex items-center px-6 py-3 hover:bg-blue-800
                    {{ request()->routeIs('admin.ticket-categories.*') ? 'bg-red-600' : '' }}">
                      <i class="fas fa-tags w-6"></i>
                  <span>Ticket Categories</span>
            </a>      

               </nav>


</aside>
