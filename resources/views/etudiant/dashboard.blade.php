<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <div>
        <h1>Tableau de bord Étudiant</h1>
        <p>Bienvenue sur la plateforme d'équivalence</p>
    </div>
    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
        @csrf
        <button type="submit" style="padding: 10px 20px; background-color: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 14px;">
            Déconnexion
        </button>
    </form>
</div>
<a href="#">Remplir une demande d'équivalence</a>