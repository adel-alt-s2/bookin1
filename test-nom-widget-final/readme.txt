Test Nom Widget Final
=====================

Plugin simple pour ajouter un widget Elementor affichant un champ 'nom' et un bouton.
Lors du clic sur le bouton, le nom saisi est affiché en dessous.

Installation:
1. Téléversez le fichier ZIP via Extensions → Ajouter → Téléverser l'extension.
2. Activez le plugin.
3. Éditez une page avec Elementor et cherchez "Test Nom Widget" dans la catégorie "General".
4. Glissez-déposez le widget sur la page.

Notes:
- Le script JS est chargé uniquement quand le widget est rendu (en utilisant get_script_depends()).
- Le plugin vérifie la présence d'Elementor avant d'enregistrer le widget.
- Les entrées sont échappées côté rendu pour éviter les problèmes XSS.
