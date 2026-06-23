from fpdf import FPDF

class PDF(FPDF):
    def header(self):
        self.set_font("helvetica", "B", 15)
        self.cell(0, 10, "Charte Graphique - DLS Corporation (PME Gestion)", align="C")
        self.ln(20)

    def footer(self):
        self.set_y(-15)
        self.set_font("helvetica", "I", 8)
        self.cell(0, 10, f"Page {self.page_no()}", align="C")

pdf = PDF()
pdf.add_page()
pdf.set_font("helvetica", size=11)

content = """
1. Le Logo
Le logo "DLS CORPORATION" allie rigueur et dynamisme.
- Utilisation principale : Sur fond blanc ou gris très clair.
- Symbole : Les courbes elliptiques encadrant le texte doivent inspirer l'arrondi des éléments d'interface.

2. La Palette de Couleurs
L'interface repose sur deux couleurs fortes issues du logo, complétées par des couleurs neutres et sémantiques.

Couleurs de la Marque :
- Bleu DLS (Primaire) : #0F4A86
  Utilisation : Boutons d'actions principaux (Créer, Sauvegarder), menus de navigation (Sidebar), liens actifs.
  Signification : Confiance, technologie, gestion sérieuse.
  
- Vert DLS (Secondaire) : #00A651
  Utilisation : Icônes de succès, pastilles de validation, boutons secondaires d'ajout rapide, graphiques de croissance.
  Signification : Croissance financière, validation, dynamisme.

Couleurs Neutres (Structure) :
- Fond d'application : Gris très clair #F9FAFB
- Texte principal : Gris anthracite #1F2937
- Bordures & Lignes : Gris clair #E5E7EB

Couleurs Sémantiques (Gestion) :
- Erreur / Danger : Rouge vif #DC2626 (Suppressions, ruptures de stock)
- Attention / Avertissement : Orange #F59E0B (Stocks faibles)

3. Typographie
Pour garantir une lisibilité optimale des données financières et de gestion, nous utilisons des polices modernes et épurées.

- Police Principale (Titres et Boutons) : Montserrat
  Pourquoi : Rappelle la géométrie et la rondeur du texte "DLS" du logo.
  Graisse : Bold (700) pour les grands titres, Medium (500) pour les boutons.

- Police Secondaire (Textes et Tableaux) : Inter
  Pourquoi : Spécialement conçue pour les interfaces informatiques, excellente lisibilité des chiffres.
  Graisse : Regular (400) pour le texte classique.

4. Composants d'Interface (UI)
Afin de se démarquer d'un thème standard, les composants de PME Gestion doivent suivre ces règles :

- Cartes (Cards) et Blocs :
  Fond : Blanc pur #FFFFFF.
  Bordures : Coins légèrement arrondis (border-radius: 0.5rem / 8px).
  Ombres : Très légères (box-shadow diffus) pour donner de la profondeur sans alourdir.

- Tableaux de données :
  Les en-têtes de colonnes doivent être en majuscules discrètes, en gris moyen.
  Lignes zébrées subtiles ou lignes de séparation grises fines pour faciliter la lecture.

- Menu Latéral (Sidebar) :
  Option A (Moderne) : Fond blanc, texte gris, avec l'icône active en Vert DLS ou Bleu DLS.
  Option B (Classique) : Fond Bleu DLS, texte blanc, avec un survol légèrement plus sombre.
"""

# Handle utf-8 string encoding by setting font to standard helvetica which supports basic latin 
# However, french accents might not work well without proper encoding in standard fpdf helvetica.
# fpdf2 handles utf-8 natively with standard fonts but if it doesn't, we might need a TTF.
# Let's try standard helvetica.
for line in content.split('\n'):
    pdf.multi_cell(0, 10, txt=line)

pdf.output("charte_graphique.pdf")
