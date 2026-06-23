from docx import Document
from docx.shared import Pt, Inches
from docx.enum.text import WD_ALIGN_PARAGRAPH
import os

doc = Document()

# Titre principal
heading = doc.add_heading('Charte Graphique - DLS Corporation (PME Gestion)', 0)
heading.alignment = WD_ALIGN_PARAGRAPH.CENTER

doc.add_paragraph('Ce document définit les directives visuelles de l\'application PME Gestion, basées sur l\'identité visuelle de DLS Corporation. L\'objectif est de garantir une interface professionnelle, cohérente et rassurante.')

# 1. Le Logo
doc.add_heading('1. Le Logo', level=1)
doc.add_paragraph('Le logo "DLS CORPORATION" allie rigueur et dynamisme.')
p = doc.add_paragraph(style='List Bullet')
p.add_run('Utilisation principale : ').bold = True
p.add_run('Sur fond blanc ou gris très clair.')
p = doc.add_paragraph(style='List Bullet')
p.add_run('Symbole : ').bold = True
p.add_run('Les courbes elliptiques encadrant le texte doivent inspirer l\'arrondi des éléments d\'interface.')

# 2. La Palette de Couleurs
doc.add_heading('2. La Palette de Couleurs', level=1)
doc.add_paragraph('L\'interface repose sur deux couleurs fortes issues du logo, complétées par des couleurs neutres et sémantiques.')

doc.add_heading('Couleurs de la Marque', level=2)
p = doc.add_paragraph(style='List Bullet')
p.add_run('Bleu DLS (Primaire) : #0F4A86\n').bold = True
p.add_run('  - Utilisation : Boutons d\'actions principaux, menus de navigation (Sidebar), liens actifs.\n')
p.add_run('  - Signification : Confiance, technologie, gestion sérieuse.')

p = doc.add_paragraph(style='List Bullet')
p.add_run('Vert DLS (Secondaire) : #00A651\n').bold = True
p.add_run('  - Utilisation : Icônes de succès, pastilles de validation, boutons secondaires.\n')
p.add_run('  - Signification : Croissance financière, validation, dynamisme.')

doc.add_heading('Couleurs Neutres (Structure)', level=2)
p = doc.add_paragraph(style='List Bullet')
p.add_run('Fond d\'application : ').bold = True
p.add_run('Gris très clair #F9FAFB')
p = doc.add_paragraph(style='List Bullet')
p.add_run('Texte principal : ').bold = True
p.add_run('Gris anthracite #1F2937')
p = doc.add_paragraph(style='List Bullet')
p.add_run('Bordures & Lignes : ').bold = True
p.add_run('Gris clair #E5E7EB')

doc.add_heading('Couleurs Sémantiques (Gestion)', level=2)
p = doc.add_paragraph(style='List Bullet')
p.add_run('Erreur / Danger : ').bold = True
p.add_run('Rouge vif #DC2626 (Suppressions, ruptures de stock)')
p = doc.add_paragraph(style='List Bullet')
p.add_run('Attention / Avertissement : ').bold = True
p.add_run('Orange #F59E0B (Stocks faibles)')

# 3. Typographie
doc.add_heading('3. Typographie', level=1)
doc.add_paragraph('Pour garantir une lisibilité optimale des données financières et de gestion, nous utilisons des polices modernes et épurées.')

p = doc.add_paragraph(style='List Bullet')
p.add_run('Police Principale (Titres et Boutons) : Montserrat\n').bold = True
p.add_run('  - Pourquoi : Rappelle la géométrie et la rondeur du texte "DLS" du logo.\n')
p.add_run('  - Graisse : Bold (700) pour les grands titres, Medium (500) pour les boutons.')

p = doc.add_paragraph(style='List Bullet')
p.add_run('Police Secondaire (Textes et Tableaux) : Inter\n').bold = True
p.add_run('  - Pourquoi : Spécialement conçue pour les interfaces informatiques, excellente lisibilité des chiffres.\n')
p.add_run('  - Graisse : Regular (400) pour le texte classique.')

# 4. Composants d'Interface (UI)
doc.add_heading('4. Composants d\'Interface (UI)', level=1)
doc.add_paragraph('Afin de se démarquer d\'un thème standard, les composants de PME Gestion doivent suivre ces règles :')

p = doc.add_paragraph(style='List Bullet')
p.add_run('Cartes (Cards) et Blocs :\n').bold = True
p.add_run('  - Fond : Blanc pur #FFFFFF.\n')
p.add_run('  - Bordures : Coins légèrement arrondis (border-radius: 0.5rem / 8px).\n')
p.add_run('  - Ombres : Très légères (box-shadow diffus) pour donner de la profondeur sans alourdir.')

p = doc.add_paragraph(style='List Bullet')
p.add_run('Tableaux de données :\n').bold = True
p.add_run('  - Les en-têtes de colonnes doivent être en majuscules discrètes, en gris moyen.\n')
p.add_run('  - Lignes zébrées subtiles ou lignes de séparation grises fines pour faciliter la lecture.')

p = doc.add_paragraph(style='List Bullet')
p.add_run('Menu Latéral (Sidebar) :\n').bold = True
p.add_run('  - Option A (Moderne) : Fond blanc, texte gris, avec l\'icône active en Vert DLS ou Bleu DLS.\n')
p.add_run('  - Option B (Classique) : Fond Bleu DLS, texte blanc, avec un survol légèrement plus sombre.')


doc.add_page_break()

doc.add_heading('5. Maquettes de l\'interface (Validation)', level=1)
doc.add_paragraph('Voici les propositions de maquettes intégrant les directives visuelles de la charte graphique :')

doc.add_page_break()

doc.add_heading('5. Propositions de Modèles d\'Interface (UI Kits)', level=1)
doc.add_paragraph('Voici 4 propositions de design complet (kits UI) basées sur la charte graphique DLS Corporation, présentant chacune une déclinaison visuelle différente (Corporate, Dark, Minimaliste, et Glassmorphism).')

corporate_img = '/home/aizen/.gemini/antigravity/brain/d5fee3a7-bbf5-4ffa-bb5c-b6c9163384a9/ui_kit_corporate_1781913654227.png'
if os.path.exists(corporate_img):
    doc.add_heading('Modèle 1 : Classique & Institutionnel ("Corporate")', level=2)
    doc.add_picture(corporate_img, width=Inches(6.0))

dark_img = '/home/aizen/.gemini/antigravity/brain/d5fee3a7-bbf5-4ffa-bb5c-b6c9163384a9/ui_kit_dark_1781913663164.png'
if os.path.exists(dark_img):
    doc.add_heading('Modèle 2 : Sombre & Audacieux ("Dark Mode")', level=2)
    doc.add_picture(dark_img, width=Inches(6.0))

min_img = '/home/aizen/.gemini/antigravity/brain/d5fee3a7-bbf5-4ffa-bb5c-b6c9163384a9/ui_kit_minimalist_dls_1781913722082.png'
if os.path.exists(min_img):
    doc.add_heading('Modèle 3 : Minimaliste & Aéré ("Airy")', level=2)
    doc.add_picture(min_img, width=Inches(6.0))

glass_img = '/home/aizen/.gemini/antigravity/brain/d5fee3a7-bbf5-4ffa-bb5c-b6c9163384a9/ui_kit_glass_dls_1781913733106.png'
if os.path.exists(glass_img):
    doc.add_heading('Modèle 4 : Verre dépoli ("Glassmorphism")', level=2)
    doc.add_picture(glass_img, width=Inches(6.0))

doc.save('charte_graphique_kits.docx')
print("File generated successfully")
