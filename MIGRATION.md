# Guide de Migration AGRE Custom
## InfinityFree → Vercel (Frontend) + Railway (Backend/DB)

---

## ✅ Modifications Effectuées

### 1. Connexion Base de Données (`includes/db.php`)
**Avant :** Identifiants en dur (InfinityFree)
**Après :** Variables d'environnement

```php
$host     = $_ENV['DB_HOST']     ?? getenv('DB_HOST')     ?? 'localhost';
$dbname   = $_ENV['DB_NAME']     ?? getenv('DB_NAME')     ?? 'agre_custom';
$user     = $_ENV['DB_USER']     ?? getenv('DB_USER')     ?? 'root';
$password = $_ENV['DB_PASS']     ?? getenv('DB_PASS')     ?? '';
$port     = $_ENV['DB_PORT']     ?? getenv('DB_PORT')     ?? '3306';
```

### 2. Configuration Site (`includes/header.php`)
- **URL dynamique** : `$siteUrl` récupérée depuis `$_ENV['SITE_URL']`
- **Chemins relatifs** : Fonts corrigés (`/agre-custom/assets/font/` → `assets/font/`)
- **HTML valide** : Suppression de la balise `<head>` dupliquée

### 3. Configuration Vercel (`vercel.json`)
```json
{
  "version": 2,
  "builds": [{"src": "*.php", "use": "vercel-php@0.6.1"}],
  "routes": [...]
}
```

### 4. Configuration Railway (`railway.json`)
Configuration Nixpacks pour PHP 8.2 avec extension PDO MySQL.

---

## 📋 Étapes de Déploiement

### Étape 1 : Préparer la Base de Données sur Railway

1. **Créer un projet Railway** : https://railway.app
2. **Ajouter une base MySQL** :
   - New → Database → Add MySQL
   - Attendre le provisionnement
3. **Récupérer les credentials** :
   - Variables → Copier `MYSQL_URL` ou les variables individuelles
   - Format : `mysql://user:pass@host:port/database`

4. **Importer la structure** :
   ```sql
   CREATE TABLE orders (
       id INT AUTO_INCREMENT PRIMARY KEY,
       order_number VARCHAR(50) UNIQUE NOT NULL,
       customer_name VARCHAR(255) NOT NULL,
       email VARCHAR(255) NOT NULL,
       phone VARCHAR(20),
       address TEXT NOT NULL,
       city VARCHAR(100) NOT NULL,
       zipcode VARCHAR(10) NOT NULL,
       payment_method VARCHAR(20) DEFAULT 'card',
       total_amount DECIMAL(10,2) NOT NULL,
       status ENUM('pending','confirmed','shipped','delivered','cancelled') DEFAULT 'pending',
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   );

   CREATE TABLE order_items (
       id INT AUTO_INCREMENT PRIMARY KEY,
       order_id INT NOT NULL,
       product_id VARCHAR(50) NOT NULL,
       product_name VARCHAR(255) NOT NULL,
       price DECIMAL(10,2) NOT NULL,
       quantity INT NOT NULL,
       subtotal DECIMAL(10,2) NOT NULL,
       FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
   );
   ```

### Étape 2 : Déployer sur Railway (Backend)

1. **Connecter le repo GitHub** à Railway
2. **Configurer les variables d'environnement** :
   ```
   DB_HOST=your-mysql-host.railway.internal
   DB_PORT=3306
   DB_NAME=railway
   DB_USER=root
   DB_PASS=your-password
   SITE_URL=https://agre-custom-backend.up.railway.app
   ```
3. **Déployer** : Railway détecte automatiquement `railway.json`

### Étape 3 : Déployer sur Vercel (Frontend)

1. **Importer le projet** sur Vercel
2. **Configurer les variables** :
   ```
   DB_HOST=your-mysql-host.railway.internal  # même DB que Railway
   DB_PORT=3306
   DB_NAME=railway
   DB_USER=root
   DB_PASS=your-password
   SITE_URL=https://agre-custom.vercel.app
   ```
3. **Déployer**

**Note** : Le runtime Vercel-PHP ne supporte pas bien les sessions persistantes. Pour le panier, considérer :
- Solution A : Tout garder sur Railway (recommandé)
- Solution B : Utiliser des cookies/localStorage + API

### Étape 4 : Option Recommandée (Full Railway)

Pour simplifier, déployer **tout sur Railway** :
```bash
# Railway CLI
railway login
railway init
railway up
```

Cela donne :
- Frontend + Backend : `https://agre-custom.up.railway.app`
- Base de données : MySQL interne Railway (même network)

---

## 🔧 Configuration des Variables d'Environnement

| Variable | Description | Exemple |
|----------|-------------|---------|
| `DB_HOST` | Host MySQL | `mysql.railway.internal` |
| `DB_PORT` | Port MySQL | `3306` |
| `DB_NAME` | Nom de la base | `railway` |
| `DB_USER` | Utilisateur | `root` |
| `DB_PASS` | Mot de passe | `********` |
| `SITE_URL` | URL publique | `https://agre-custom.railway.app` |

---

## ⚠️ Points d'Attention

### Sessions PHP
- **Vercel** : Sessions non persistantes (serverless) → Panier perdu entre rechargements
- **Railway** : Sessions persistantes avec filesystem → Fonctionne normalement

**Solution recommandée** : Déployer sur Railway uniquement, ou migrer le panier vers une solution stateless (JWT/localStorage + API).

### Images
Les images sont dans `assets/img_2/` et sont servies comme fichiers statiques. Aucun changement requis.

### Fonts
Les polices locales sont maintenant chargées avec des chemins relatifs (`assets/font/`).

---

## 🚀 Commandes Utiles

### Test Local avec Variables d'Environnement
```bash
# Copier le fichier exemple
cp .env.example .env

# Éditer .env avec vos valeurs
# Puis lancer le serveur PHP
php -S localhost:8000
```

### Vérifier la Connexion DB
```php
<?php
require 'includes/db.php';
echo "Connexion OK !";
var_dump($pdo->query("SELECT 1")->fetch());
```

---

## 📁 Fichiers Modifiés/Créés

| Fichier | Action | Description |
|---------|--------|-------------|
| `includes/db.php` | ✅ Modifié | Variables d'environnement |
| `includes/header.php` | ✅ Modifié | URL dynamique + chemins relatifs |
| `vercel.json` | ✅ Créé | Configuration Vercel |
| `railway.json` | ✅ Créé | Configuration Railway |
| `.env.example` | ✅ Créé | Template variables d'env |
| `MIGRATION.md` | ✅ Créé | Ce guide |

---

## 📝 Checklist Avant Mise en Production

- [ ] Base de données créée sur Railway avec tables importées
- [ ] Variables d'environnement configurées
- [ ] `SITE_URL` mis à jour avec l'URL de production
- [ ] Images uploadées (si besoin de CDN, migrer vers Cloudinary/AWS S3)
- [ ] Test du panier (ajouter, modifier, supprimer)
- [ ] Test du processus de commande complet
- [ ] Test du dashboard admin (`admin_orders.php`)

---

**Questions ?** Contacter : agrekevin09@gmail.com
