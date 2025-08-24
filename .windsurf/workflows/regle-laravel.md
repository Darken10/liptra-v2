---
description: il faut suivre uniquement les bonne pratique de laravel
auto_execution_mode: 1
---

# ✅ Bonnes pratiques Laravel 12 + Livewire + Filament

## 🧱 Structure du projet

### ✅ Organisation du code
- Séparer le code par domaine :
  - `App\Filament\Resources\UserResource`
  - `App\Filament\Pages\Dashboard`
  - `App\Livewire\Components\FormStep`
- Extraire la logique métier dans des Services ou Actions.
- Créer des dossiers `Actions`, `Services`, `Rules`, `Policies` bien définis.

### ✅ Nommage cohérent
- Utiliser des noms explicites :
  - Ressources : `UserResource`, `OrderResource`
  - Pages : `Dashboard`, `Reports`
  - Actions : `ApproveOrderAction`, `SendEmailAction`

---

## 🧠 Filament : Bonnes pratiques

### ✅ Ressources
- Ne pas surcharger la classe Resource.
- Utiliser les `RelationsManagers` pour gérer les relations.
- Déclarer explicitement les colonnes visibles dans les tables.
- Définir les `permissions` et les `policies`.

### ✅ Formulaires
- Utiliser les components de formulaire Filament (`TextInput`, `Select`, `DatePicker`, etc.).
- Grouper les champs en `Tabs`, `Sections`, ou `Fieldset`.
- Toujours spécifier :
  - `->required()`
  - `->maxLength()`
  - `->placeholder()`
- Utiliser `->columnSpanFull()` pour les champs larges.

### ✅ Tables et Actions
- Créer des `Actions` personnalisées avec confirmations et notifications.
- Protéger les actions sensibles avec des policies.
- Utiliser des `BulkActions` quand nécessaire.
- Ajouter `->icon()` pour une meilleure UX.

---

## ⚙️ Laravel + Livewire : bonnes pratiques générales

### ✅ Composants Livewire
- Utiliser Livewire hors admin pour les formulaires front, filtres, etc.
- Utiliser des Events Livewire + `notification()` Filament pour le feedback.
- Eviter les rechargements inutiles (`wire:model.lazy`, `wire:init`, etc.).
- Utiliser `wire:key` dans les listes dynamiques.

### ✅ Validation
- Utiliser `FormRequest` pour les règles complexes.
- Valider systématiquement dans les composants avec `$this->validate()`.

---

## 🔐 Sécurité

- Protéger les pages avec les middlewares :
  - `auth`
  - `verified`
  - `can`
- Définir des `Policies` pour toutes les resources Filament.
- Ne jamais afficher de champs sensibles dans les tables (e.g. `password`, `api_token`).

---

