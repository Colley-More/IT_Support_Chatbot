<aside class="w-72 bg-blue-900 text-white flex flex-col">

    <!-- Aimsoft Logo -->
    <div class="p-6 border-b border-blue-800 flex justify-center">

        <img src="{{ asset('images/Aimsoft_logo.png') }}"
             alt="AIMSOFT Logo"
             class="h-14 w-auto"/>

    </div>


    <!-- Navigation -->

    <nav class="flex-1 py-3">

        <ul class="space-y-2">

            <!-- Dashboard -->

            <li>

                <a href="{{ route('user.dashboard') }}"
                   class="flex items-center px-6 py-3 hover:bg-blue-800 transition">

                    <i class="fas fa-home w-6"></i>

                    Dashboard

                </a>

            </li>

            <!-- Knowledge Base -->

            <li>

                <a href="{{ route('user.knowledge-base.index') }}"
                   class="flex items-center px-6 py-3 hover:bg-blue-800 transition">

                    <i class="fas fa-book w-6"></i>

                    Knowledge Base

                </a>

            </li>

            

            <!-- FAQ -->
              <li>

                <a href="{{ route('user.faqs.index') }}"
                   class="flex items-center px-6 py-3 hover:bg-blue-800 transition
                   {{ request()->routeIs('user.faqs.*') ? 'bg-red-600' : '' }}">

                    <i class="fas fa-question-circle w-6"></i>

                    FAQ

                </a>

            </li>
            

            

            <!-- AI Chatbot -->

            <li>

                <a href="{{ route('user.chatbot.index') }}"
                 class="flex items-center px-6 py-3 hover:bg-blue-800
                   {{ request()->routeIs('user.chatbot.*') ? 'bg-red-600' : '' }}">

                 <i class="fas fa-robot w-6"></i>

                   <span>AI Chatbot</span>

                  </a>

            </li>

            <!-- My Tickets -->
            <li>
    <a href="{{ route('user.tickets.index') }}"
       class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 transition">

        <i class="fas fa-ticket-alt w-6"></i>

        <span class="ml-3">
            My Tickets
        </span>

    </a>
</li>

                    

        </ul>

    </nav>

</aside>
