# API Documentation
# مكتب عناني للتدقيق والمراجعة - Anany Audit & Assurance Office

---

## Overview

| Item | Details |
|------|---------|
| **Base URL (Production)** | `https://ananywebapp-hwducydddteydcg5.westus3-01.azurewebsites.net/api` |
| **Base URL (Local)** | `http://localhost:8000/api` |
| **API Version** | v1.0 |
| **Response Format** | JSON |
| **Authentication** | Laravel Sanctum (Bearer Token) |

---

## Authentication

### Overview
- **Frontend API**: No authentication required
- **Admin API**: Requires Sanctum Bearer Token

### Getting a Token
```http
POST /api/admin/login
Content-Type: application/json

{
  "email": "admin@example.com",
  "password": "password"
}
```

### Using the Token
```http
Authorization: Bearer {your_token_here}
```

---

## Response Format

### Success Response
```json
{
  "status": true,
  "message": "Operation successful",
  "data": { ... }
}
```

### Error Response
```json
{
  "status": false,
  "message": "Error message",
  "errors": { ... }
}
```

---

## Frontend API Endpoints

> **Note**: All frontend endpoints are public and do not require authentication.

### Home Page

#### Get All Home Page Data
```http
GET /api/frontend/home
```

**Response:**
```json
{
  "success": true,
  "data": {
    "about": {
      "name": "مكتب عناني للتدقيق والمراجعة",
      "tagline": "مؤسسة مهنية متكاملة",
      "intro": "...",
      "vision": "...",
      "mission": "...",
      "values": "..."
    },
    "hero": {
      "title": "...",
      "subtitle": "...",
      "description": "...",
      "cta_text": "تواصل معنا",
      "cta_link": "/contact",
      "video_url": "..."
    },
    "services": [...],
    "industries": [...],
    "achievements": [...],
    "investment_opportunities": [...],
    "statistics": {
      "years_experience": 15,
      "clients_served": 500,
      "projects_completed": 1200,
      "team_members": 50,
      "success_rate": 98.5
    },
    "why_choose_us": {
      "title": "...",
      "description": "...",
      "points": [...]
    },
    "contact_cta": {
      "title": "...",
      "description": "...",
      "phone": "...",
      "email": "...",
      "whatsapp": "..."
    }
  },
  "message": "Home page data retrieved successfully"
}
```

---

#### Get Hero Section
```http
GET /api/frontend/home/hero
```

**Response:**
```json
{
  "success": true,
  "data": {
    "title": "مكتب عناني للتدقيق والمراجعة",
    "subtitle": "شريكك الموثوق",
    "description": "...",
    "cta_text": "تواصل معنا",
    "cta_link": "/contact",
    "video_url": "..."
  },
  "message": "Hero section data retrieved successfully"
}
```

---

#### Get About Section
```http
GET /api/frontend/home/about
```

**Response:**
```json
{
  "success": true,
  "data": {
    "name": "مكتب عناني للتدقيق والمراجعة",
    "tagline": "مؤسسة مهنية متكاملة",
    "intro": "...",
    "vision": "...",
    "mission": "...",
    "values": "..."
  },
  "message": "About section data retrieved successfully"
}
```

---

#### Get Featured Services
```http
GET /api/frontend/home/services
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name_ar": "التدقيق والمراجعة",
      "name_en": "Audit & Review",
      "slug": "audit-review",
      "description_ar": "...",
      "description_en": "...",
      "icon": "shield-check",
      "featured_image": "...",
      "category_slug": "audit",
      "is_featured": true,
      "is_active": true,
      "order": 1
    }
  ],
  "message": "Featured services retrieved successfully"
}
```

---

#### Get Industries
```http
GET /api/frontend/home/industries
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name_ar": "الصناعة",
      "name_en": "Manufacturing",
      "slug": "manufacturing",
      "description_ar": "...",
      "description_en": "...",
      "icon": "factory",
      "image": "...",
      "is_active": true,
      "order": 1
    }
  ],
  "message": "Industries retrieved successfully"
}
```

---

#### Get Achievements
```http
GET /api/frontend/home/achievements
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title_ar": "مشروع تدقيق ناجح",
      "title_en": "Successful Audit Project",
      "description_ar": "...",
      "description_en": "...",
      "type": "audit",
      "client_name": "شركة ABC",
      "image": "...",
      "results_ar": "...",
      "results_en": "...",
      "is_featured": true,
      "is_published": true
    }
  ],
  "message": "Achievements retrieved successfully"
}
```

---

#### Get Investment Opportunities
```http
GET /api/frontend/home/investment-opportunities
```

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title_ar": "فرصة استثمارية",
      "title_en": "Investment Opportunity",
      "slug": "investment-opportunity-1",
      "description_ar": "...",
      "sector_ar": "التكنولوجيا",
      "investment_type": "equity",
      "initial_investment": 100000,
      "expected_roi_percentage": 25,
      "roi_period_years": 3,
      "risk_level": "medium",
      "featured_image": "...",
      "is_featured": true,
      "is_active": true
    }
  ],
  "message": "Investment opportunities retrieved successfully"
}
```

---

#### Get Statistics
```http
GET /api/frontend/home/statistics
```

**Response:**
```json
{
  "success": true,
  "data": {
    "years_experience": 15,
    "clients_served": 500,
    "projects_completed": 1200,
    "team_members": 50,
    "success_rate": 98.5
  },
  "message": "Statistics retrieved successfully"
}
```

---

#### Get Why Choose Us
```http
GET /api/frontend/home/why-choose-us
```

**Response:**
```json
{
  "success": true,
  "data": {
    "title": "لماذا يختار العملاء مكتب عناني؟",
    "description": "...",
    "points": [
      "خبرة تزيد عن 15 عاماً",
      "فريق متخصص ومعتمد",
      "التزام بالمعايير الدولية"
    ]
  },
  "message": "Why choose us data retrieved successfully"
}
```

---

## Admin API Endpoints

> **Note**: All admin endpoints require authentication via Sanctum Bearer Token.

### Authentication

#### Login
```http
POST /api/admin/login
Content-Type: application/json
```

**Request Body:**
```json
{
  "email": "admin@example.com",
  "password": "password"
}
```

**Response:**
```json
{
  "status": true,
  "message": "Logged in successfully",
  "data": {
    "user": {
      "id": 1,
      "name": "Admin User",
      "email": "admin@example.com",
      "phone": "+201234567890",
      "role": "admin",
      "roles": ["admin"],
      "permissions": ["manage-services", "manage-articles", ...],
      "is_active": true,
      "last_login": "2025-12-31T10:00:00.000000Z",
      "email_verified_at": "2025-12-01T00:00:00.000000Z",
      "created_at": "2025-12-01T00:00:00.000000Z",
      "updated_at": "2025-12-31T10:00:00.000000Z"
    },
    "token": "1|abc123xyz..."
  }
}
```

---

#### Logout
```http
POST /api/admin/logout
Authorization: Bearer {token}
```

**Response:**
```json
{
  "status": true,
  "message": "Logged out successfully",
  "data": null
}
```

---

#### Get Current User
```http
GET /api/admin/user
Authorization: Bearer {token}
```

**Response:**
```json
{
  "status": true,
  "message": "Operation successful",
  "data": {
    "id": 1,
    "name": "Admin User",
    "email": "admin@example.com",
    "phone": "+201234567890",
    "role": "admin",
    "roles": ["admin"],
    "permissions": [...],
    "is_active": true,
    "last_login": "2025-12-31T10:00:00.000000Z"
  }
}
```

---

### Services Management

#### List All Services
```http
GET /api/admin/services
Authorization: Bearer {token}
```

**Response:**
```json
{
  "status": true,
  "message": "Operation successful",
  "data": [
    {
      "id": 1,
      "name_ar": "التدقيق والمراجعة",
      "name_en": "Audit & Review",
      "slug": "audit-review",
      "description_ar": "...",
      "description_en": "...",
      "full_description_ar": "...",
      "full_description_en": "...",
      "icon": "shield-check",
      "featured_image": "services/audit.jpg",
      "category_slug": "audit",
      "meta_description": "...",
      "is_featured": true,
      "is_active": true,
      "order": 1,
      "created_at": "...",
      "updated_at": "..."
    }
  ]
}
```

---

#### Create Service
```http
POST /api/admin/services
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Request Body:**
| Field | Type | Required | Description |
|-------|------|----------|-------------|
| name_ar | string | Yes | Arabic name |
| name_en | string | No | English name |
| description_ar | string | No | Arabic description |
| description_en | string | No | English description |
| full_description_ar | string | No | Full Arabic description |
| full_description_en | string | No | Full English description |
| icon | string | No | Icon name |
| featured_image | file | No | Image file (max 2MB) |
| category_slug | string | No | Category slug |
| is_featured | boolean | No | Featured flag |
| is_active | boolean | No | Active flag |
| order | integer | No | Display order |

**Response:** `201 Created`
```json
{
  "status": true,
  "message": "Service created successfully",
  "data": { ... }
}
```

---

#### Get Service
```http
GET /api/admin/services/{id}
Authorization: Bearer {token}
```

---

#### Update Service
```http
PUT /api/admin/services/{id}
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

---

#### Delete Service
```http
DELETE /api/admin/services/{id}
Authorization: Bearer {token}
```

**Response:** `200 OK`
```json
{
  "status": true,
  "message": "Service deleted successfully",
  "data": null
}
```

---

### Industries Management

#### List All Industries
```http
GET /api/admin/industries
Authorization: Bearer {token}
```

---

#### Create Industry
```http
POST /api/admin/industries
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Request Body:**
| Field | Type | Required | Description |
|-------|------|----------|-------------|
| name_ar | string | Yes | Arabic name |
| name_en | string | No | English name |
| description_ar | string | No | Arabic description |
| description_en | string | No | English description |
| image | file | No | Image file (max 2MB) |
| icon | string | No | Icon name |

**Response:** `201 Created`

---

#### Get Industry
```http
GET /api/admin/industries/{id}
Authorization: Bearer {token}
```

---

#### Update Industry
```http
PUT /api/admin/industries/{id}
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

---

#### Delete Industry
```http
DELETE /api/admin/industries/{id}
Authorization: Bearer {token}
```

**Response:** `204 No Content`

---

### Achievements Management

#### List All Achievements
```http
GET /api/admin/achievements
Authorization: Bearer {token}
```

**Response:**
```json
[
  {
    "id": 1,
    "title_ar": "مشروع تدقيق ناجح",
    "title_en": "Successful Audit Project",
    "description_ar": "...",
    "description_en": "...",
    "type": "audit",
    "client_name": "شركة ABC",
    "client_industry_id": 1,
    "service_id": 1,
    "image": "achievements/project1.jpg",
    "featured_image": "...",
    "results_ar": "...",
    "results_en": "...",
    "order": 1,
    "is_featured": true,
    "is_published": true,
    "published_at": "2025-12-01T00:00:00.000000Z",
    "industry": { ... },
    "service": { ... }
  }
]
```

---

#### Create Achievement
```http
POST /api/admin/achievements
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Request Body:**
| Field | Type | Required | Description |
|-------|------|----------|-------------|
| title_ar | string | Yes | Arabic title |
| title_en | string | No | English title |
| description_ar | string | No | Arabic description |
| description_en | string | No | English description |
| type | string | No | Achievement type |
| client_name | string | No | Client name |
| client_industry_id | integer | No | Industry ID |
| service_id | integer | No | Service ID |
| image | file | No | Image (max 2MB) |
| featured_image | file | No | Featured image (max 2MB) |
| results_ar | string | No | Arabic results |
| results_en | string | No | English results |
| is_featured | boolean | No | Featured flag |
| is_published | boolean | No | Published flag |
| published_at | date | No | Publish date |

---

#### Get Achievement
```http
GET /api/admin/achievements/{id}
Authorization: Bearer {token}
```

---

#### Update Achievement
```http
PUT /api/admin/achievements/{id}
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

---

#### Delete Achievement
```http
DELETE /api/admin/achievements/{id}
Authorization: Bearer {token}
```

**Response:** `204 No Content`

---

### Articles Management (Knowledge Center)

#### List All Articles
```http
GET /api/admin/articles
Authorization: Bearer {token}
```

**Query Parameters:**
| Parameter | Type | Description |
|-----------|------|-------------|
| type | string | Filter by type (article, tax, financial, economic, awareness, guide) |

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "title_ar": "دليل الفاتورة الإلكترونية",
      "title_en": "E-Invoice Guide",
      "slug": "e-invoice-guide-abc123",
      "content_ar": "...",
      "content_en": "...",
      "excerpt_ar": "...",
      "excerpt_en": "...",
      "featured_image": "articles/einvoice.jpg",
      "downloadable_file": "articles/files/guide.pdf",
      "file_name": "guide.pdf",
      "type": "guide",
      "category_id": 1,
      "author_id": 1,
      "views_count": 150,
      "download_count": 45,
      "is_featured": true,
      "is_downloadable": true,
      "is_published": true,
      "published_at": "2025-12-01T00:00:00.000000Z",
      "meta_keywords": "...",
      "meta_description": "...",
      "author": { ... }
    }
  ],
  "links": { ... },
  "meta": { ... }
}
```

---

#### Create Article
```http
POST /api/admin/articles
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Request Body:**
| Field | Type | Required | Description |
|-------|------|----------|-------------|
| title_ar | string | Yes | Arabic title |
| title_en | string | No | English title |
| content_ar | string | No | Arabic content |
| content_en | string | No | English content |
| excerpt_ar | string | No | Arabic excerpt |
| excerpt_en | string | No | English excerpt |
| featured_image | file | No | Image (max 2MB) |
| type | string | Yes | Article type |
| category_id | string | No | Category ID |
| is_featured | boolean | No | Featured flag |
| is_published | boolean | No | Published flag |
| published_at | date | No | Publish date |
| meta_keywords | string | No | SEO keywords |
| meta_description | string | No | SEO description |

**Article Types:**
- `article` - مقال عام
- `tax` - ضرائب
- `financial` - مالي
- `economic` - اقتصادي
- `awareness` - توعوي
- `guide` - دليل

---

#### Get Article
```http
GET /api/admin/articles/{id}
Authorization: Bearer {token}
```

---

#### Update Article
```http
PUT /api/admin/articles/{id}
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

---

#### Delete Article
```http
DELETE /api/admin/articles/{id}
Authorization: Bearer {token}
```

**Response:** `204 No Content`

---

### Investment Opportunities Management

#### List All Investment Opportunities
```http
GET /api/admin/investment-opportunities
Authorization: Bearer {token}
```

**Response:**
```json
[
  {
    "id": 1,
    "title_ar": "فرصة استثمارية في التكنولوجيا",
    "title_en": "Tech Investment Opportunity",
    "slug": "tech-investment-abc123",
    "description_ar": "...",
    "description_en": "...",
    "full_analysis_ar": "...",
    "full_analysis_en": "...",
    "sector_ar": "التكنولوجيا",
    "sector_en": "Technology",
    "investment_type": "equity",
    "initial_investment": 100000,
    "expected_roi_percentage": 25.5,
    "roi_period_years": 3,
    "risk_level": "medium",
    "featured_image": "investments/covers/tech.jpg",
    "gallery": ["investments/gallery/1.jpg", "investments/gallery/2.jpg"],
    "financial_summary": {
      "revenue_projection": 500000,
      "break_even_months": 18
    },
    "is_featured": true,
    "is_active": true,
    "published_at": "2025-12-01T00:00:00.000000Z"
  }
]
```

---

#### Create Investment Opportunity
```http
POST /api/admin/investment-opportunities
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

**Request Body:**
| Field | Type | Required | Description |
|-------|------|----------|-------------|
| title_ar | string | Yes | Arabic title |
| title_en | string | No | English title |
| description_ar | string | No | Arabic description |
| description_en | string | No | English description |
| full_analysis_ar | string | No | Full Arabic analysis |
| full_analysis_en | string | No | Full English analysis |
| sector_ar | string | No | Arabic sector |
| sector_en | string | No | English sector |
| investment_type | string | No | Investment type |
| initial_investment | numeric | No | Initial investment amount |
| expected_roi_percentage | numeric | No | Expected ROI % |
| roi_period_years | numeric | No | ROI period in years |
| risk_level | string | No | Risk level (low, medium, high) |
| featured_image | file | No | Cover image (max 2MB) |
| gallery[] | file[] | No | Gallery images (max 10MB each) |
| financial_summary | object | No | Financial summary JSON |
| is_featured | boolean | No | Featured flag |
| is_active | boolean | No | Active flag |

---

#### Get Investment Opportunity
```http
GET /api/admin/investment-opportunities/{id}
Authorization: Bearer {token}
```

---

#### Update Investment Opportunity
```http
PUT /api/admin/investment-opportunities/{id}
Authorization: Bearer {token}
Content-Type: multipart/form-data
```

---

#### Delete Investment Opportunity
```http
DELETE /api/admin/investment-opportunities/{id}
Authorization: Bearer {token}
```

**Response:** `204 No Content`

---

### Contact Submissions Management

#### List All Contact Submissions
```http
GET /api/admin/contact-submissions
Authorization: Bearer {token}
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "name": "أحمد محمد",
      "email": "ahmed@example.com",
      "phone": "+201234567890",
      "subject": "استفسار عن خدمات التدقيق",
      "message": "...",
      "service_interested_in": "audit",
      "ip_address": "192.168.1.1",
      "is_read": false,
      "created_at": "2025-12-31T10:00:00.000000Z",
      "updated_at": "2025-12-31T10:00:00.000000Z"
    }
  ],
  "links": { ... },
  "meta": { ... }
}
```

---

#### Get Contact Submission
```http
GET /api/admin/contact-submissions/{id}
Authorization: Bearer {token}
```

**Note:** Automatically marks the submission as read.

---

#### Mark as Read
```http
PUT /api/admin/contact-submissions/{id}/mark-read
Authorization: Bearer {token}
```

**Response:**
```json
{
  "id": 1,
  "name": "أحمد محمد",
  "is_read": true,
  ...
}
```

---

#### Respond to Submission
```http
PUT /api/admin/contact-submissions/{id}/respond
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "response_message": "شكراً لتواصلكم، سيتم الرد عليكم قريباً"
}
```

**Response:**
```json
{
  "message": "Response recorded",
  "data": { ... }
}
```

---

### Newsletters Management

#### List All Newsletter Subscriptions
```http
GET /api/admin/newsletters
Authorization: Bearer {token}
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "email": "subscriber@example.com",
      "created_at": "2025-12-31T10:00:00.000000Z"
    }
  ]
}
```

---

#### Delete Newsletter Subscription
```http
DELETE /api/admin/newsletters/{id}
Authorization: Bearer {token}
```

**Response:** `204 No Content`

---

### Settings Management

#### Get All Settings
```http
GET /api/admin/settings
Authorization: Bearer {token}
```

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "key": "office_name",
      "value": "مكتب عناني للتدقيق والمراجعة",
      "type": "string"
    },
    {
      "id": 2,
      "key": "stat_years_experience",
      "value": "15",
      "type": "string"
    }
  ]
}
```

---

#### Update Settings
```http
POST /api/admin/settings
Authorization: Bearer {token}
Content-Type: application/json
```

**Request Body:**
```json
{
  "settings": [
    { "key": "office_name", "value": "مكتب عناني للتدقيق والمراجعة" },
    { "key": "stat_years_experience", "value": "15" },
    { "key": "contact_phone", "value": "+201234567890" }
  ]
}
```

---

### Analytics Dashboard

#### Get Dashboard Analytics
```http
GET /api/admin/analytics/dashboard
Authorization: Bearer {token}
```

**Response:**
```json
{
  "status": true,
  "message": "Dashboard analytics retrieved successfully",
  "data": {
    "overview": {
      "total_services": 12,
      "active_services": 10,
      "total_industries": 8,
      "active_industries": 8,
      "total_achievements": 25,
      "published_achievements": 20,
      "total_investments": 5,
      "active_investments": 3,
      "total_articles": 50,
      "published_articles": 45,
      "total_faqs": 30,
      "active_faqs": 28,
      "total_users": 5,
      "active_users": 4
    },
    "recent_activity": {
      "new_contacts_today": 3,
      "new_contacts_week": 15,
      "new_newsletters_today": 2,
      "new_newsletters_week": 10
    },
    "content_stats": {
      "featured_services": 6,
      "featured_achievements": 6,
      "featured_investments": 3
    },
    "recent_contacts": [
      {
        "id": 1,
        "name": "أحمد محمد",
        "email": "ahmed@example.com",
        "subject": "استفسار",
        "created_at": "2025-12-31T10:00:00.000000Z"
      }
    ],
    "recent_newsletters": [
      {
        "id": 1,
        "email": "subscriber@example.com",
        "created_at": "2025-12-31T10:00:00.000000Z"
      }
    ]
  }
}
```

---

### Additional CRUD Resources

The following resources follow standard RESTful CRUD patterns:

#### FAQs
```http
GET    /api/admin/faqs              # List all FAQs
POST   /api/admin/faqs              # Create FAQ
GET    /api/admin/faqs/{id}         # Get FAQ
PUT    /api/admin/faqs/{id}         # Update FAQ
DELETE /api/admin/faqs/{id}         # Delete FAQ
```

#### Team Members
```http
GET    /api/admin/team-members              # List all team members
POST   /api/admin/team-members              # Create team member
GET    /api/admin/team-members/{id}         # Get team member
PUT    /api/admin/team-members/{id}         # Update team member
DELETE /api/admin/team-members/{id}         # Delete team member
```

#### ISO Standards
```http
GET    /api/admin/iso-standards              # List all ISO standards
POST   /api/admin/iso-standards              # Create ISO standard
GET    /api/admin/iso-standards/{id}         # Get ISO standard
PUT    /api/admin/iso-standards/{id}         # Update ISO standard
DELETE /api/admin/iso-standards/{id}         # Delete ISO standard
```

#### Pages
```http
GET    /api/admin/pages              # List all pages
POST   /api/admin/pages              # Create page
GET    /api/admin/pages/{id}         # Get page
PUT    /api/admin/pages/{id}         # Update page
DELETE /api/admin/pages/{id}         # Delete page
```

---

## Error Codes

| HTTP Code | Description |
|-----------|-------------|
| 200 | Success |
| 201 | Created |
| 204 | No Content (successful deletion) |
| 400 | Bad Request |
| 401 | Unauthorized |
| 403 | Forbidden |
| 404 | Not Found |
| 422 | Validation Error |
| 500 | Server Error |

---

## Validation Error Response

```json
{
  "message": "The given data was invalid.",
  "errors": {
    "title_ar": ["The title ar field is required."],
    "email": ["The email must be a valid email address."]
  }
}
```

---

## Available Settings Keys

### Office Information
| Key | Description |
|-----|-------------|
| office_name | Office name |
| office_tagline | Office tagline |
| office_intro | Office introduction |
| office_vision | Vision statement |
| office_mission | Mission statement |
| office_values | Core values |

### Hero Section
| Key | Description |
|-----|-------------|
| hero_title | Hero title |
| hero_subtitle | Hero subtitle |
| hero_description | Hero description |
| hero_cta_text | CTA button text |
| hero_cta_link | CTA button link |
| hero_video_url | Video URL |

### Statistics
| Key | Description |
|-----|-------------|
| stat_years_experience | Years of experience |
| stat_clients_served | Number of clients |
| stat_projects_completed | Completed projects |
| stat_team_members | Team members count |
| stat_success_rate | Success rate percentage |

### Why Choose Us
| Key | Description |
|-----|-------------|
| why_choose_title | Section title |
| why_choose_description | Section description |
| why_choose_points | Points (JSON array) |

### Contact Information
| Key | Description |
|-----|-------------|
| contact_cta_title | CTA title |
| contact_cta_description | CTA description |
| contact_phone | Phone number |
| contact_email | Email address |
| contact_whatsapp | WhatsApp number |
| contact_address | Physical address |

### Social Media
| Key | Description |
|-----|-------------|
| social_facebook | Facebook URL |
| social_twitter | Twitter URL |
| social_linkedin | LinkedIn URL |
| social_instagram | Instagram URL |

### SEO
| Key | Description |
|-----|-------------|
| seo_home_title | Home page title |
| seo_home_description | Home page description |
| seo_home_keywords | Home page keywords |

---

## Service Categories

| Slug | Arabic Name | English Name |
|------|-------------|--------------|
| audit | التدقيق والمراجعة | Audit & Review |
| tax | الخدمات الضريبية | Tax Services |
| corporate | خدمات الشركات | Corporate Services |
| advisory | الاستشارات الإدارية | Advisory Services |
| legal | الاستشارات القانونية | Legal Services |
| advanced | خدمات متقدمة | Advanced Services |

---

## User Roles

| Role | Description |
|------|-------------|
| admin | Full access to all features |
| editor | Can manage content |
| viewer | Read-only access |

---

## Rate Limiting

API requests are rate-limited to prevent abuse:
- **Authenticated requests**: 60 requests per minute
- **Unauthenticated requests**: 30 requests per minute

---

## CORS

The API supports Cross-Origin Resource Sharing (CORS) for all origins in development mode. In production, configure allowed origins in the `.env` file.

---

## Changelog

### Version 1.0.0 (December 2025)
- Initial API release
- Frontend endpoints for home page
- Admin CRUD endpoints for all resources
- Authentication via Laravel Sanctum
- Analytics dashboard endpoint

---

**Last Updated:** December 31, 2025
