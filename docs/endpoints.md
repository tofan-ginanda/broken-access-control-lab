# Endpoint

## Web

- `GET /login`, `POST /login`, `POST /logout`
- `GET /dashboard`
- `GET /profile`, `PUT /profile`, `PUT /profile/password`
- `GET /profiles/{user}`, `PUT /profiles/{user}`
- `GET /tickets`, `GET /tickets/create`, `POST /tickets`
- `GET /tickets/{ticket}`, `GET /tickets/{ticket}/edit`, `PUT /tickets/{ticket}`
- `POST /tickets/{ticket}/comments`
- `POST /tickets/{ticket}/attachments`
- `GET /attachments/{attachment}/download`
- `GET /staff/tickets`, `GET /staff/tickets/{ticket}`
- `PATCH /staff/tickets/{ticket}/status`
- `POST /staff/tickets/{ticket}/comments`
- `GET /admin/users`, `GET /admin/users/{user}`
- `PATCH /admin/users/{user}/role`, `PATCH /admin/users/{user}/status`
- `DELETE /admin/users/{user}`
- `GET /admin/tickets`
- `PATCH /admin/tickets/{ticket}/assign`, `PATCH /admin/tickets/{ticket}/status`
- `DELETE /admin/tickets/{ticket}`
- `GET /admin/audit-logs`

## API

Semua endpoint API memakai prefix `/api/v1`.

- `POST /login`
- `POST /logout`
- `GET /me`, `PUT /me`, `PUT /me/password`
- `GET /profiles/{user}`, `PUT /profiles/{user}`
- `GET /tickets`, `POST /tickets`, `GET /tickets/{ticket}`, `PUT /tickets/{ticket}`, `DELETE /tickets/{ticket}`
- `POST /tickets/{ticket}/comments`
- `POST /tickets/{ticket}/attachments`
- `GET /attachments/{attachment}`
- `GET /attachments/{attachment}/download`
- `PATCH /tickets/{ticket}/assign`, `PATCH /tickets/{ticket}/status`
- `GET /admin/users`
- `GET /admin/users/{user}`
- `PATCH /admin/users/{user}/role`, `PATCH /admin/users/{user}/status`
- `DELETE /admin/users/{user}`
- `PATCH /admin/tickets/{ticket}/assign`, `PATCH /admin/tickets/{ticket}/status`
