<x-layouts.admin>

<div class="space-y-8">

    <!-- Welcome Banner -->
    <div class="bg-white rounded-xl shadow-lg p-6">

        <h1 class="text-3xl font-bold text-blue-900">
            Welcome {{ Auth::user()->name }}
        </h1>

        <p class="mt-2 text-gray-600">
            Manage users, knowledge resources and monitor the entire support system from one place.
        </p>

    </div>

    <!-- ===========================
            SYSTEM STATISTICS
    ============================ -->

    <h2 class="text-2xl font-bold text-blue-900">
        System Statistics
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        <div class="bg-blue-900 rounded-xl shadow-lg p-4">
            <h3 class="text-white font-semibold">
                Administrators
            </h3>

            <p class="text-4xl font-bold text-white mt-3">
                {{ $stats['admins'] }}
            </p>
        </div>

        <div class="bg-blue-900 rounded-xl shadow-lg p-4">
            <h3 class="text-white font-semibold">
                Support Agents
            </h3>

            <p class="text-4xl font-bold text-white mt-3">
                {{ $stats['agents'] }}
            </p>
        </div>

        <div class="bg-blue-900 rounded-xl shadow-lg p-4">
            <h3 class="text-white font-semibold">
                End Users
            </h3>

            <p class="text-4xl font-bold text-white mt-3">
                {{ $stats['users'] }}
            </p>
        </div>

        <div class="bg-blue-900 rounded-xl shadow-lg p-4">
            <h3 class="text-white font-semibold">
                Active Users
            </h3>

            <p class="text-4xl font-bold text-white mt-3">
                {{ $stats['active_users'] }}
            </p>
        </div>

    </div>


           
     <h2 class="text-2xl font-bold text-blue-900">
        Quick Actions
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

        <!-- User Management -->

        <a href="{{ route('admin.users.index') }}"
           class="bg-blue-900 hover:bg-blue-800 text-white rounded-xl shadow-lg p-4 text-center">

            <h3 class="text-xl font-bold">
                User Management
            </h3>

            <p class="mt-2">
                Create, edit and manage system users.
            </p>

        </a>

        <!-- Create Knowledge Base Article -->

        <a href="{{ route('admin.knowledge-base.create') }}"
           class="bg-blue-900 hover:bg-blue-800 text-white rounded-xl shadow-lg p-4 text-center">

            <h3 class="text-xl font-bold">
                Create KB Article
            </h3>

            <p class="mt-2">
                Add a new Knowledge Base article.
            </p>

        </a>

        <!-- Knowledge Base Categories -->


        <!-- FAQs -->

        <a href="{{ route('admin.faqs.index') }}"
           class="bg-blue-900 hover:bg-blue-800 text-white rounded-xl shadow-lg p-4 text-center">

            <h3 class="text-xl font-bold">
                FAQ Management
            </h3>

            <p class="mt-2">
                Create and manage FAQs.
            </p>

        </a>

        <!-- FAQ Categories -->

        

        <!-- AI Chatbot -->

        <a href="{{ route('admin.chatbot.index') }}"
           class="bg-blue-900 hover:bg-blue-800 text-white rounded-xl shadow-lg p-4 text-center">

            <h3 class="text-xl font-bold">
                AI Chatbot
            </h3>

            <p class="mt-2">
                Ask the AI Assistant.
            </p>

        </a>

        <!-- Ticket Module -->

        <a href="{{ route('admin.tickets.index') }}"
        class="bg-blue-900 hover:bg-blue-800 text-white rounded-xl shadow-lg p-4 text-center">
        <h3 class="text-xl font-bold">
            Ticket Management
            </h3>
                 <p class="mt-2">
                View, assign and manage support tickets.
    
                </p>
            </a>

                <!-- Ticket Categories -->
           <a href="{{ route('admin.ticket-categories.create') }}"
                class="bg-blue-900 hover:bg-blue-800 text-white rounded-xl shadow-lg p-4 text-center">
                     <h3 class="text-xl font-bold">Ticket Categories</h3>
                   <p class="mt-2">Create and manage ticket categories.</p>
           </a> 

    </div>

    <!-- ===========================
            RECENT ACTIVITY
    ============================ -->

    <div class="bg-white rounded-xl shadow-lg p-6">

        <h2 class="text-2xl font-bold text-blue-900 mb-4">
            Recent Activity
        </h2>

        <p class="text-gray-500">
            Activity logs will appear here as users, agents and administrators interact with the system.
        </p>

    </div>

</div>

</x-layouts.admin>





