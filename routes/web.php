<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatbotController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\KnowledgeBaseController;
use App\Http\Controllers\Admin\KnowledgeBaseCategoryController;
use App\Http\Controllers\Admin\FAQCategoryController;
use App\Http\Controllers\Admin\FAQController;
use App\Http\Controllers\Admin\TicketCategoryController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;

// Agent Controllers
use App\Http\Controllers\Agent\DashboardController as AgentDashboardController;
use App\Http\Controllers\Agent\KnowledgeBaseController as AgentKnowledgeBaseController;
use App\Http\Controllers\Agent\FAQController as AgentFAQController;
use App\Http\Controllers\Agent\TicketController as AgentTicketController;

// User Controllers
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\KnowledgeBaseController as UserKnowledgeBaseController;
use App\Http\Controllers\User\FAQController as UserFAQController;
use App\Http\Controllers\User\TicketController as UserTicketController;

// Welcome Page
Route::get('/', function () {
    return view('welcome');
});

// Dashboard Redirect
Route::middleware('auth')->get('/dashboard', function () {
    return match (Auth::user()->role) {
        'admin' => app(AdminDashboardController::class)->index(),
        'agent' => app(AgentDashboardController::class)->index(),
        default => app(UserDashboardController::class)->index(),
    };
})->name('dashboard');

// Admin Routes
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // User Management
        Route::resource('users', AdminUserController::class);
        Route::post('users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');

        // Knowledge Base
        Route::resource('knowledge-base', KnowledgeBaseController::class);
        Route::resource('knowledge-base-categories', KnowledgeBaseCategoryController::class);

        // FAQ Module
        Route::resource('faq-categories', FAQCategoryController::class);
        Route::resource('faqs', FAQController::class);

        // Tickets Module & Categories
        Route::resource('ticket-categories', TicketCategoryController::class);
        Route::post('tickets/{ticket}/assign', [AdminTicketController::class, 'assignAgent'])->name('tickets.assign');
        Route::resource('tickets', AdminTicketController::class);

        // AI Chatbot
        Route::get('/chatbot', [ChatbotController::class, 'adminIndex'])->name('chatbot.index');
        Route::post('/chatbot/send', [ChatbotController::class, 'send'])->name('chatbot.send');
    });

// Agent Routes
Route::middleware(['auth', 'role:agent'])
    ->prefix('agent')
    ->name('agent.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [AgentDashboardController::class, 'index'])->name('dashboard');

        // Knowledge Base
        Route::get('/knowledge-base', [AgentKnowledgeBaseController::class, 'index'])->name('knowledge-base.index');
        Route::get('/knowledge-base/{knowledge_base}', [AgentKnowledgeBaseController::class, 'show'])->name('knowledge-base.show');

        // FAQ Module
        Route::get('/faqs', [AgentFAQController::class, 'index'])->name('faqs.index');
        Route::get('/faqs/{faq}', [AgentFAQController::class, 'show'])->name('faqs.show');

        // Ticket Module
        Route::get('/tickets', [AgentTicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/{ticket}', [AgentTicketController::class, 'show'])->name('tickets.show');
        Route::put('/tickets/{ticket}', [AgentTicketController::class, 'update'])->name('tickets.update');
        

        // AI Chatbot
        Route::get('/chatbot', [ChatbotController::class, 'agentIndex'])->name('chatbot.index');
        Route::post('/chatbot/send', [ChatbotController::class, 'send'])->name('chatbot.send');
    });

// User Routes
Route::middleware(['auth', 'role:user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');

        // Knowledge Base
        Route::get('/knowledge-base', [UserKnowledgeBaseController::class, 'index'])->name('knowledge-base.index');
        Route::get('/knowledge-base/{knowledge_base}', [UserKnowledgeBaseController::class, 'show'])->name('knowledge-base.show');

        // FAQ Module
        Route::get('/faqs', [UserFAQController::class, 'index'])->name('faqs.index');
        Route::get('/faqs/{faq}', [UserFAQController::class, 'show'])->name('faqs.show');

        // Tickets Module
        Route::resource('tickets', UserTicketController::class);

        // AI Chatbot
        Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
        Route::post('/chatbot/send', [ChatbotController::class, 'send'])->name('chatbot.send');
    });

// Shared Knowledge Base
Route::middleware('auth')->group(function () {
    Route::get('/knowledge-base/{knowledge_base}', [KnowledgeBaseController::class, 'show'])->name('article.show');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
