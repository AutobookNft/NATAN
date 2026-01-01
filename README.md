# 🔗 NATAN Federation Layer

Layer di federazione per i progetti NATAN_* (NATAN_LOC, NATAN_COMPANY, etc.).

Gestisce:
- **Aggregazioni** - Gruppi di tenant (Regioni, Aziende, Custom)
- **Membership** - Quali tenant appartengono a quali aggregazioni
- **Connessioni** - Richieste di comunicazione cross-tenant
- **Canali** - Per future implementazioni di messaggistica

---

## 📦 Installazione

```bash
# Copia .env
cp .env.example .env

# Configura database PostgreSQL
# Modifica .env con:
# DB_CONNECTION=pgsql
# DB_HOST=localhost
# DB_DATABASE=natan_federation
# DB_USERNAME=...
# DB_PASSWORD=...

# Genera key
php artisan key:generate

# Crea database
createdb natan_federation

# Migra
php artisan migrate

# Avvia server
php artisan serve --port=8003
```

---

## 🔌 API Endpoints

### Aggregations

| Method | Endpoint | Descrizione |
|--------|----------|-------------|
| GET | `/api/aggregations?project_code=NATAN_LOC` | Lista aggregazioni |
| GET | `/api/aggregations/tenant/{tenantId}` | Aggregazioni di un tenant |
| POST | `/api/aggregations` | Crea aggregazione |
| GET | `/api/aggregations/{id}` | Dettaglio aggregazione |
| PUT | `/api/aggregations/{id}` | Aggiorna aggregazione |
| DELETE | `/api/aggregations/{id}` | Elimina aggregazione |
| POST | `/api/aggregations/{id}/members` | Aggiungi tenant |
| DELETE | `/api/aggregations/{id}/members/{tenantId}` | Rimuovi tenant |

### Connection Requests

| Method | Endpoint | Descrizione |
|--------|----------|-------------|
| GET | `/api/connections?tenant_id=xxx` | Lista richieste |
| POST | `/api/connections` | Crea richiesta |
| POST | `/api/connections/{id}/accept` | Accetta |
| POST | `/api/connections/{id}/reject` | Rifiuta |

### Health Check

| Method | Endpoint | Descrizione |
|--------|----------|-------------|
| GET | `/api/health` | Status del servizio |

---

## 🗄️ Database Schema

```
aggregations
├── id
├── name
├── type (region, company, custom)
├── project_code (NATAN_LOC, NATAN_COMPANY)
├── is_default
├── created_by_type (staff, tenant_admin)
├── created_by_user_id
└── metadata (JSON)

aggregation_members
├── id
├── aggregation_id
├── tenant_id
├── tenant_name
├── project_code
├── role (owner, admin, member)
├── is_active
├── joined_at
├── expires_at
└── permissions (JSON)

connection_requests
├── id
├── from_tenant_id / from_tenant_name
├── to_tenant_id / to_tenant_name
├── project_code
├── status (pending, accepted, rejected)
├── message
├── requester_user_id
├── responder_user_id
└── responded_at

communication_channels
├── id
├── aggregation_id
├── type (direct, group, broadcast)
├── name
├── status (pending, active, closed)
├── participants (JSON array of tenant_ids)
├── created_by_tenant_id
└── metadata (JSON)
```

---

## 🔐 Autenticazione

Questo servizio NON gestisce autenticazione utente.
I progetti NATAN_* devono autenticare gli utenti via EGI-CORE e passare i token/claims nelle chiamate API a NATAN.

Futuro: implementare middleware per validare JWT da EGI-CORE.

---

## 📊 Architettura

```
EGI-HUB (Control Plane)
    │
    ├── NATAN (Federation Layer) ← Questo progetto
    │       │
    │       ├── NATAN_LOC (PA/Comuni)
    │       └── NATAN_COMPANY (Aziende)
    │
    ├── florenceArtEgi
    └── Tosca_bandi
```

---

*Ultima modifica: 2026-01-01*
