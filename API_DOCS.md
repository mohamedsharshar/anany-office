# API Documentation - Home Page Endpoints

## Base URL
```
http://your-domain.com/api/frontend
```

## Authentication
No authentication required for frontend endpoints.

## Endpoints

### 1. Get All Home Page Data
**GET** `/home`

Returns all data needed for the home page in a single request.

**Response:**
```json
{
  "success": true,
  "data": {
    "about": {
      "name": "مكتب عناني للتدقيق والمراجعة",
      "tagline": "...",
      "intro": "...",
      "vision": "...",
      "mission": "...",
      "values": "..."
    },
    "hero": {
      "title": "...",
      "subtitle": "...",
      "description": "...",
      "cta_text": "...",
      "cta_link": "...",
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

### 2. Get Hero Section
**GET** `/home/hero`

Returns hero section data only.

### 3. Get About Section
**GET** `/home/about`

Returns about office data (vision, mission, intro).

**Response:**
```json
{
  "success": true,
  "data": {
    "name": "مكتب عناني للتدقيق والمراجعة",
    "tagline": "مؤسسة مهنية متكاملة...",
    "intro": "...",
    "vision": "...",
    "mission": "...",
    "values": "..."
  },
  "message": "About section data retrieved successfully"
}
```

### 4. Get Featured Services
**GET** `/home/services`

Returns top 6 featured services.

### 5. Get Industries
**GET** `/home/industries`

Returns active industries (up to 8).

### 6. Get Achievements
**GET** `/home/achievements`

Returns latest featured achievements (up to 6).

### 7. Get Investment Opportunities
**GET** `/home/investment-opportunities`

Returns featured investment opportunities (up to 3).

### 8. Get Statistics
**GET** `/home/statistics`

Returns office statistics.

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

### 9. Get Why Choose Us
**GET** `/home/why-choose-us`

Returns why choose us section data with points.

## Error Responses

All endpoints return error responses in the following format:

```json
{
  "success": false,
  "message": "Error message",
  "error": "Detailed error (only in debug mode)"
}
```

## Settings Available

The following settings are seeded automatically:

### Office Info
- `office_name`
- `office_tagline`
- `office_intro`
- `office_vision`
- `office_mission`
- `office_values`

### Hero Section
- `hero_title`
- `hero_subtitle`
- `hero_description`
- `hero_cta_text`
- `hero_cta_link`
- `hero_video_url`

### Statistics
- `stat_years_experience`
- `stat_clients_served`
- `stat_projects_completed`
- `stat_team_members`
- `stat_success_rate`

### Why Choose Us
- `why_choose_title`
- `why_choose_description`
- `why_choose_points` (JSON)

### Contact CTA
- `contact_cta_title`
- `contact_cta_description`
- `contact_phone`
- `contact_email`
- `contact_whatsapp`
- `contact_address`

### Social Media
- `social_facebook`
- `social_twitter`
- `social_linkedin`
- `social_instagram`

### SEO
- `seo_home_title`
- `seo_home_description`
- `seo_home_keywords`

## Notes

1. All responses are in JSON format
2. All text content is in Arabic by default
3. Services, Industries, Achievements, and Investment Opportunities need to be added separately using their respective seeders
4. Statistics can be updated through the Settings table
5. The `is_featured` and `is_active` flags control what appears on the home page
