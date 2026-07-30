<aside class="w-72 bg-blue-900 text-white flex flex-col">

    <!-- AIMSOFT Logo -->

    <div class="p-6 border-b border-blue-800 flex justify-center">

        <img src="{{ asset('images/Aimsoft_logo.png') }}"
             alt="AIMSOFT Logo"
             class="h-14 w-auto"/>

    </div>

    <!-- Navigation -->

    <nav class="flex-1 py-6">

        <ul class="space-y-2">

            <!-- Dashboard -->

            <li>

                <a href="{{ route('agent.dashboard') }}"
                   class="flex items-center px-6 py-3 hover:bg-blue-800 transition">

                    <i class="fas fa-home w-6"></i>

                    Dashboard

                </a>

            </li>

            <!-- Knowledge Base -->

            <li>

                <a href="{{ route('agent.knowledge-base.index') }}"
                   class="flex items-center px-6 py-3 hover:bg-blue-800 transition">

                    <i class="fas fa-book w-6"></i>

                    Knowledge Base

                </a>

            </li>

            

            <!-- Ticket Module -->

            <li>
                     <a href="{{ route('agent.tickets.index') }}"
                  class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 transition">

               <i class="fas fa-ticket-alt w-6"></i>

                   <span class="ml-3">
                     Assigned Tickets
                   </span>

                 </a>
                 </li>

            <!-- FAQ -->

            <li>

                <a href="{{ route('agent.faqs.index') }}"
                   class="flex items-center px-6 py-3 hover:bg-blue-800 transition
                   {{ request()->routeIs('agent.faqs.*') ? 'bg-red-600' : '' }}">

                    <i class="fas fa-question-circle w-6"></i>

                    FAQ

                </a>

            </li>

            <!-- AI Chatbot -->

            <a href="{{ route('agent.chatbot.index') }}"
                  class="flex items-center px-6 py-3 hover:bg-blue-800
                {{ request()->routeIs('agent.chatbot.*') ? 'bg-red-600' : '' }}">

              <i class="fas fa-robot w-6"></i>

                <span>AI Chatbot</span>

            </a>

        </ul>

    </nav>

</aside>
