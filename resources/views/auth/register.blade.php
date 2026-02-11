<x-layout>
    <x-slot name="title"> GreenTech Login </x-slot>
     <main class="min-h-screen py-12 px-6">
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-1 gap-8">
                <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-8 max-w-md mx-auto w-full">
                    <div class="mb-8">
                        <h2 class="font-serif text-3xl font-bold text-primary mb-2">Inscription</h2>
                        <p class="text-gray-600">Créez votre compte GreenTech</p>
                    </div>

                    <form id="registerForm" action="{{ route('auth.register') }}" method="POST" class="space-y-6">
                        @csrf
                        <div>
                            <label for="register-name" class="block text-sm font-semibold text-gray-700 mb-2">
                                Nom complet
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-user text-gray-400 text-sm"></i>
                                </div>
                                <input 
                                    type="text" 
                                    id="register-name" 
                                    name="name"
                                    class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent transition-colors"
                                    placeholder="Jean Dupont"
                                    value="{{ old('name') }}"
                                >
                            </div>
                            @error('name')
                                <p class="mt-2 text-sm text-red-600" id="register-name-error">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                   {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Email Field -->
                        <div>
                            <label for="register-email" class="block text-sm font-semibold text-gray-700 mb-2">
                                Email
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-envelope text-gray-400 text-sm"></i>
                                </div>
                                <input 
                                    type="email" 
                                    id="register-email" 
                                    name="email"
                                    class="w-full pl-11 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent transition-colors"
                                    placeholder="vous@exemple.com"
                                    value="{{ old('email') }}"
                                >
                            </div>
                            @error('email')
                                <p class="mt-2 text-sm text-red-600" id="register-email-error">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                   {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Password Field -->
                        <div>
                            <label for="register-password" class="block text-sm font-semibold text-gray-700 mb-2">
                                Mot de passe
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400 text-sm"></i>
                                </div>
                                <input 
                                    type="password" 
                                    id="register-password" 
                                    name="password"
                                    class="w-full pl-11 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent transition-colors"
                                    placeholder="••••••••"
                                >
                                <button 
                                    type="button" 
                                    id="toggle-register-password"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600"
                                >
                                    <i class="fas fa-eye text-sm"></i>
                                </button>
                            </div>
                            @error('password')    
                                <p class="mt-2 text-sm text-red-600" id="register-password-error">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                   {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Confirm Password Field -->
                        <div>
                            <label for="register-confirm-password" class="block text-sm font-semibold text-gray-700 mb-2">
                                Confirmer le mot de passe
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <i class="fas fa-lock text-gray-400 text-sm"></i>
                                </div>
                                <input 
                                    type="password" 
                                    id="register-confirm-password" 
                                    name="password_confirmation"
                                    class="w-full pl-11 pr-12 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-accent focus:border-accent transition-colors"
                                    placeholder="••••••••"
                                >
                                <button 
                                    type="button" 
                                    id="toggle-confirm-password"
                                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600"
                                >
                                    <i class="fas fa-eye text-sm"></i>
                                </button>
                            </div>
                            @error('password_confirmation')
                                <p class="mt-2 text-sm text-red-600" id="register-confirm-password-error">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Terms -->
                        <div>
                            <label class="flex items-start">
                                <input type="checkbox" id="terms" class="w-4 h-4 text-primary border-gray-300 rounded focus:ring-accent mt-0.5">
                                <span class="ml-2 text-sm text-gray-600">
                                    J'accepte les <a href="#" class="text-primary hover:text-primary-light font-medium">conditions d'utilisation</a> et la <a href="#" class="text-primary hover:text-primary-light font-medium">politique de confidentialité</a>
                                </span>
                            </label>
                            @error('server')
                                <p class="mt-2 text-sm text-red-600" id="terms-error">
                                    <i class="fas fa-exclamation-circle text-xs"></i>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Server Error Message -->
                        <div class="hidden p-4 bg-red-50 border border-red-200 rounded-lg" id="server-error">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-exclamation-triangle text-red-600 mt-0.5"></i>
                                <div class="flex-1">
                                    <h4 class="text-sm font-semibold text-red-800 mb-1">Erreur d'inscription</h4>
                                    <p class="text-sm text-red-700" id="server-error-message">
                                        Une erreur est survenue. Veuillez réessayer.
                                    </p>
                                </div>
                                <button type="button" id="close-error" class="text-red-400 hover:text-red-600">
                                    <i class="fas fa-times text-sm"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit"
                            class="w-full bg-primary text-white py-3 rounded-lg font-semibold hover:bg-primary-light transition-all hover:-translate-y-0.5 hover:shadow-lg flex items-center justify-center gap-2"
                        >
                            <i class="fas fa-user-plus text-sm"></i>
                            Créer mon compte
                        </button>
                    </form>

                    <div class="mt-6 text-center">
                        <p class="text-gray-600 text-sm">
                            Déjà un compte ? 
                            <a href="{{ route('auth.login') }}" class="text-primary hover:text-primary-light font-semibold">
                                Se connecter
                            </a>
                        </p>
                    </div>
                </div>
                
            </div>
        </div>
    </main>
</x-layout>