<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - SmartStore</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .login-container {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        h1 { text-align: center; color: #333; margin-bottom: 1.5rem; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; margin-bottom: 0.5rem; font-weight: bold; }
        input { width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 0.75rem; background: #3B82F6; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 1rem; font-weight: bold; }
        button:hover { background: #2563EB; }
        .error { color: red; font-size: 0.875rem; margin-top: 0.25rem; }
    </style>
</head>
<body>
    <div class="login-container">
        <h1>SmartStore - Connexion</h1>
        
        @if ($errors->any())
            <div style="background: #fee; padding: 1rem; border-radius: 4px; margin-bottom: 1rem; border-left: 4px solid red;">
                @foreach ($errors->all() as $error)
                    <p style="margin: 0; color: red;">{{ $error }}</p>
                @endforeach
            </div>
        @endif
        
        <form method="POST" action="{{ route('login') }}">
            @csrf
            
            <div class="form-group">
                <label for="email">Email ou Nom d'utilisateur</label>
                <input type="text" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}" 
                       required 
                       autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" 
                       id="password" 
                       name="password" 
                       required>
            </div>
            
            <div class="form-group" style="display: flex; align-items: center;">
                <input type="checkbox" 
                       id="remember" 
                       name="remember" 
                       style="width: auto; margin-right: 0.5rem;">
                <label for="remember" style="margin: 0; font-weight: normal;">Se souvenir de moi</label>
            </div>
            
            <button type="submit">Se connecter</button>
        </form>
    </div>
</body>
</html>