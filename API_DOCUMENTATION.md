# NBM Academy API Documentation

Complete API documentation for the Udemy-like learning platform.

## Base URL
```
http://localhost/api
```

## Authentication
All protected routes require Bearer token authentication:
```
Authorization: Bearer YOUR_ACCESS_TOKEN
Accept: application/json
Content-Type: application/json
```

---

## User Roles & Permissions

### Roles:
- **superadmin**: Full system access
- **admin**: Approve courses, manage categories, moderate reviews
- **instructor**: Create and manage courses, sections, and lessons
- **user**: Enroll in courses, leave reviews, track progress

---

## 1. Authentication

### Register
```http
POST /api/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "token": "your-access-token"
}
```

### Login
```http
POST /api/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "token": "your-access-token"
}
```

### Get Profile
```http
GET /api/profile
Authorization: Bearer YOUR_ACCESS_TOKEN
```

---

## 2. Categories

### Get All Categories (Public)
```http
GET /api/categories
```

**Response:**
```json
[
  {
    "id": 1,
    "name": "Web Development",
    "slug": "web-development",
    "description": "Learn web development",
    "is_active": true,
    "courses_count": 10
  }
]
```

### Get Single Category (Public)
```http
GET /api/categories/{id}
```

### Create Category (Admin/Superadmin)
```http
POST /api/categories
Authorization: Bearer YOUR_ACCESS_TOKEN

{
  "name": "Web Development",
  "description": "Learn web development from scratch",
  "is_active": true
}
```

### Update Category (Admin/Superadmin)
```http
PUT /api/categories/{id}
Authorization: Bearer YOUR_ACCESS_TOKEN

{
  "name": "Web Development",
  "description": "Updated description",
  "is_active": true
}
```

### Delete Category (Admin/Superadmin)
```http
DELETE /api/categories/{id}
Authorization: Bearer YOUR_ACCESS_TOKEN
```

---

## 3. Courses

### Get All Courses (Public)
```http
GET /api/courses?category_id=1&level=beginner&search=react
```

**Query Parameters:**
- `category_id`: Filter by category
- `level`: beginner|intermediate|advanced
- `search`: Search in title and description
- `page`: Pagination

**Response:**
```json
{
  "data": [
    {
      "id": 1,
      "title": "Complete Web Development Bootcamp",
      "slug": "complete-web-development-bootcamp-1234",
      "description": "Learn web development from scratch",
      "price": 49.99,
      "level": "beginner",
      "status": "published",
      "thumbnail": "https://...",
      "preview_video": "https://...",
      "duration": 120,
      "instructor": {
        "id": 2,
        "name": "Jane Smith"
      },
      "category": {
        "id": 1,
        "name": "Web Development"
      }
    }
  ],
  "meta": {
    "current_page": 1,
    "total": 50
  }
}
```

### Get Single Course (Public)
```http
GET /api/courses/{id}
```

**Response:**
```json
{
  "id": 1,
  "title": "Complete Web Development Bootcamp",
  "description": "...",
  "what_you_will_learn": "HTML, CSS, JavaScript...",
  "requirements": "Basic computer knowledge",
  "price": 49.99,
  "level": "beginner",
  "status": "published",
  "average_rating": 4.5,
  "total_students": 1250,
  "instructor": {...},
  "category": {...},
  "sections": [
    {
      "id": 1,
      "title": "Introduction",
      "order": 1,
      "lessons": [
        {
          "id": 1,
          "title": "Welcome to the course",
          "type": "video",
          "duration": 5,
          "is_preview": true
        }
      ]
    }
  ],
  "reviews": [...]
}
```

### Get My Courses (Instructor)
```http
GET /api/my-courses
Authorization: Bearer YOUR_ACCESS_TOKEN
```

### Create Course (Instructor)
```http
POST /api/courses
Authorization: Bearer YOUR_ACCESS_TOKEN

{
  "category_id": 1,
  "title": "Complete React Course",
  "description": "Learn React from scratch",
  "what_you_will_learn": "React hooks, Redux, etc.",
  "requirements": "Basic JavaScript knowledge",
  "price": 49.99,
  "level": "beginner",
  "thumbnail": "https://...",
  "preview_video": "https://..."
}
```

### Update Course (Instructor - own courses)
```http
PUT /api/courses/{id}
Authorization: Bearer YOUR_ACCESS_TOKEN

{
  "category_id": 1,
  "title": "Updated Course Title",
  "description": "Updated description",
  "price": 59.99,
  "level": "intermediate"
}
```

### Submit Course for Approval (Instructor)
```http
POST /api/courses/{id}/submit
Authorization: Bearer YOUR_ACCESS_TOKEN
```

### Get Pending Courses (Admin)
```http
GET /api/courses/pending/all
Authorization: Bearer YOUR_ACCESS_TOKEN
```

### Approve Course (Admin)
```http
POST /api/courses/{id}/approve
Authorization: Bearer YOUR_ACCESS_TOKEN
```

### Reject Course (Admin)
```http
POST /api/courses/{id}/reject
Authorization: Bearer YOUR_ACCESS_TOKEN
```

### Delete Course (Instructor - own courses)
```http
DELETE /api/courses/{id}
Authorization: Bearer YOUR_ACCESS_TOKEN
```

---

## 4. Sections

### Get Course Sections (Instructor)
```http
GET /api/courses/{courseId}/sections
Authorization: Bearer YOUR_ACCESS_TOKEN
```

### Create Section (Instructor)
```http
POST /api/sections
Authorization: Bearer YOUR_ACCESS_TOKEN

{
  "course_id": 1,
  "title": "Introduction to React",
  "order": 1
}
```

### Update Section (Instructor)
```http
PUT /api/sections/{id}
Authorization: Bearer YOUR_ACCESS_TOKEN

{
  "title": "Updated Section Title",
  "order": 1
}
```

### Delete Section (Instructor)
```http
DELETE /api/sections/{id}
Authorization: Bearer YOUR_ACCESS_TOKEN
```

---

## 5. Lessons

### Get Section Lessons (Instructor)
```http
GET /api/sections/{sectionId}/lessons
Authorization: Bearer YOUR_ACCESS_TOKEN
```

### Create Lesson (Instructor)
```http
POST /api/lessons
Authorization: Bearer YOUR_ACCESS_TOKEN

{
  "section_id": 1,
  "title": "Introduction to React Hooks",
  "content": "Lesson content here...",
  "type": "video",
  "video_url": "https://...",
  "duration": 15,
  "order": 1,
  "is_preview": false
}
```

**Types:** video, article, quiz

### Update Lesson (Instructor)
```http
PUT /api/lessons/{id}
Authorization: Bearer YOUR_ACCESS_TOKEN

{
  "title": "Updated Lesson Title",
  "content": "Updated content",
  "type": "video",
  "video_url": "https://...",
  "duration": 20,
  "order": 1,
  "is_preview": false
}
```

### Delete Lesson (Instructor)
```http
DELETE /api/lessons/{id}
Authorization: Bearer YOUR_ACCESS_TOKEN
```

---

## 6. Enrollments

### Enroll in Course (User)
```http
POST /api/enroll
Authorization: Bearer YOUR_ACCESS_TOKEN

{
  "course_id": 1
}
```

**Response:**
```json
{
  "message": "Successfully enrolled in course",
  "enrollment": {
    "id": 1,
    "user_id": 1,
    "course_id": 1,
    "enrolled_at": "2026-01-07T10:00:00Z",
    "progress": 0,
    "course": {...}
  }
}
```

### Get My Enrollments (User)
```http
GET /api/my-enrollments
Authorization: Bearer YOUR_ACCESS_TOKEN
```

**Response:**
```json
[
  {
    "id": 1,
    "user_id": 1,
    "course_id": 1,
    "enrolled_at": "2026-01-07T10:00:00Z",
    "progress": 45,
    "completed_at": null,
    "course": {
      "id": 1,
      "title": "Complete Web Development",
      "instructor": {...},
      "category": {...}
    }
  }
]
```

### Get Enrollment Details (User)
```http
GET /api/enrollments/{courseId}
Authorization: Bearer YOUR_ACCESS_TOKEN
```

### Get Course Statistics (Instructor)
```http
GET /api/courses/{courseId}/stats
Authorization: Bearer YOUR_ACCESS_TOKEN
```

**Response:**
```json
{
  "total_enrollments": 1250,
  "completed": 890,
  "in_progress": 360,
  "average_progress": 67.5,
  "revenue": 62437.50
}
```

---

## 7. Reviews

### Get Course Reviews (Public)
```http
GET /api/courses/{courseId}/reviews
```

### Create Review (Enrolled User)
```http
POST /api/reviews
Authorization: Bearer YOUR_ACCESS_TOKEN

{
  "course_id": 1,
  "rating": 5,
  "comment": "Excellent course! Highly recommended."
}
```

**Rating:** 1-5

### Update Review (Own Review)
```http
PUT /api/reviews/{id}
Authorization: Bearer YOUR_ACCESS_TOKEN

{
  "rating": 4,
  "comment": "Updated review text"
}
```

### Delete Review (Own Review)
```http
DELETE /api/reviews/{id}
Authorization: Bearer YOUR_ACCESS_TOKEN
```

### Admin Delete Review (Admin)
```http
DELETE /api/admin/reviews/{id}
Authorization: Bearer YOUR_ACCESS_TOKEN
```

---

## 8. Progress Tracking

### Mark Lesson Complete (Enrolled User)
```http
POST /api/progress/complete-lesson
Authorization: Bearer YOUR_ACCESS_TOKEN

{
  "lesson_id": 1
}
```

**Response:**
```json
{
  "message": "Lesson marked as complete",
  "progress": {
    "id": 1,
    "user_id": 1,
    "lesson_id": 1,
    "completed": true,
    "completed_at": "2026-01-07T10:30:00Z"
  },
  "course_progress": 15
}
```

### Get Course Progress (User)
```http
GET /api/progress/course/{courseId}
Authorization: Bearer YOUR_ACCESS_TOKEN
```

**Response:**
```json
{
  "enrollment": {...},
  "total_lessons": 120,
  "completed_lessons": 45,
  "progress_percentage": 37,
  "completed_lesson_ids": [1, 2, 3, 4, 5, ...]
}
```

### Get All My Progress (User)
```http
GET /api/progress/my-progress
Authorization: Bearer YOUR_ACCESS_TOKEN
```

**Response:**
```json
[
  {
    "course": {...},
    "enrollment": {...},
    "total_lessons": 120,
    "completed_lessons": 45,
    "progress_percentage": 37
  }
]
```

---

## Error Responses

### 400 Bad Request
```json
{
  "message": "Validation error",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

### 401 Unauthorized
```json
{
  "message": "Unauthenticated."
}
```

### 403 Forbidden
```json
{
  "message": "Not enrolled in this course"
}
```

### 404 Not Found
```json
{
  "message": "Course not found"
}
```

---

## Testing the API

### Step 1: Register a User
```bash
curl -X POST http://localhost/api/register \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"name":"John Doe","email":"john@example.com","password":"password123"}'
```

### Step 2: Use the Token
```bash
curl -X GET http://localhost/api/my-enrollments \
  -H "Authorization: Bearer YOUR_TOKEN_HERE" \
  -H "Accept: application/json"
```

---

## Database Schema

### Tables Created:
- `users` - User accounts
- `categories` - Course categories
- `courses` - Course information
- `sections` - Course sections
- `lessons` - Individual lessons
- `enrollments` - User course enrollments
- `reviews` - Course reviews
- `lesson_progress` - User lesson completion tracking
- `roles` - User roles (Spatie)
- `permissions` - Permissions (Spatie)
- `oauth_access_tokens` - API tokens (Passport)

---

## Workflow Examples

### Instructor Workflow:
1. Register → Get assigned 'user' role by default
2. Admin changes role to 'instructor'
3. Create course (status: draft)
4. Add sections to course
5. Add lessons to sections
6. Submit course for approval (status: pending)
7. Admin approves course (status: published)
8. Track course statistics

### Student Workflow:
1. Register → Automatically assigned 'user' role
2. Browse courses
3. Enroll in course
4. Watch lessons
5. Mark lessons as complete
6. Track progress
7. Leave review after enrollment

### Admin Workflow:
1. Manage categories
2. Review pending courses
3. Approve/reject courses
4. Delete inappropriate reviews
5. View all system statistics

---

## Notes

- All timestamps are in UTC
- File uploads (thumbnails, videos) should be handled separately via storage service
- Price is stored as decimal(10,2)
- Progress is calculated automatically based on completed lessons
- Users can only review courses they're enrolled in
- Instructors can only edit their own courses
- Course must have at least one section and lesson before submission
