Laravel Multi-Auth, Realtime, Push, and Massive Import

A production-ready Laravel application showcasing:

Multi-authentication (separate Admin & Customer guards, dashboards, policies)

Real-time updates via Laravel Echo + Soketi (presence channels, order status live updates, live online/offline users)

Web Push Notifications (browser subscriptions, push on order status changes)

Efficient large-scale import (100k+ rows) with queues, chunked processing, batches, and retry/failure handling

✨ <h1>Features</h1>

<h2>Admin</h2>
<p>
CRUD for Products (name, description, price, image/url, category, stock)

Bulk import CSV/Excel (queued, chunked, batched, default image fallback)

View & update Order status (Pending → Shipped → Delivered)

Real-time online/offline presence of Admins & Customers (Presence Channels)

</p>

<h1>Customer</h1>

Browse/search/paginate products

Place orders (multiple items with stock checks)

Real-time order status updates (no refresh)

Opt-in to Web Push notifications

Observability & Resilience

Queue retries, failed job storage, batch monitoring

Rate limiting, authorization policies, validation

Testing: feature + unit tests for core flows

Tech Stack

Laravel (v10)

MySQL

Redis for queues/broadcast presence storage

Soketi (compatible with Pusher/Echo) for websockets

Laravel Echo on frontend

Notification Channels: WebPush (VAPID) for browser push

Spatie Simple Excel or Laravel-Excel for import (pick one)

TailwindCSS or Bootstrap (your choice) for UI

Requirements

PHP ≥ 8.1

Composer

MySQL

# Install PHP deps

composer install

# Copy env

cp .env.example .env

# Generate app key

php artisan key:generate

# Set DB/Redis/Soketi/Pusher credentials in .env (see below)

# Run migrations + seed base data (admin/customer demo users, sample products)

php artisan migrate --seed

# Build assets

npm install
npm run build # or: npm run dev

# Queue worker + websockets + app

php artisan queue:work
soketi start &
php artisan serve

<h1>Testing</h1>
<p>php artisan test</p>
<h1>Security</h1>
<p>Per-guard middleware (auth:admin, auth:customer)

Policies (e.g., OrderPolicy@view restricts to owner)

Request validation everywhere

Rate limiting on login and import endpoints

CSRF protection enabled

Avoid N+1 (eager loading in lists)</p>
