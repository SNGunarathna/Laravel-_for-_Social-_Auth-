# Google Calendar Integration Setup

This application now includes Google Calendar integration that allows users to view their Google Calendar events.

## Features

- **Google OAuth Integration**: Users can sign in with their Google account
- **Calendar Access**: View upcoming calendar events for the next 30 days
- **Event Details**: Display event title, description, time, location, and Google Calendar link
- **Responsive Design**: Works on both desktop and mobile devices

## Setup Requirements

### 1. Google Cloud Console Configuration

1. Go to [Google Cloud Console](https://console.cloud.google.com/)
2. Create a new project or select an existing one
3. Enable the Google Calendar API:
   - Go to "APIs & Services" > "Library"
   - Search for "Google Calendar API"
   - Click on it and press "Enable"

### 2. OAuth 2.0 Credentials

1. Go to "APIs & Services" > "Credentials"
2. Click "Create Credentials" > "OAuth 2.0 Client IDs"
3. Configure the OAuth consent screen if prompted
4. Set application type to "Web application"
5. Add authorized redirect URIs:
   - For local development: `http://127.0.0.1:8000/auth/google/call-back`
   - For production: `https://yourdomain.com/auth/google/call-back`
6. Copy the Client ID and Client Secret

### 3. Environment Variables

Add these to your `.env` file:

```env
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_VERIFY_SSL=true
```

## How It Works

### 1. User Authentication
- Users click "Sign in with Google" on the login page
- They're redirected to Google's OAuth consent screen
- After approval, they're redirected back with access tokens
- The application stores the tokens securely in the database

### 2. Calendar Access
- Users can access their calendar via the `/calendar` route
- The application uses the stored access token to fetch events
- Events are displayed in a clean, organized interface
- Users can click "View in Google" to open events in Google Calendar

### 3. Token Management
- Access tokens are automatically refreshed when needed
- Expired tokens trigger re-authentication
- Secure storage of tokens in the database

## Database Schema

The following fields are added to the `users` table:

- `google_id` - Google user ID
- `google_access_token` - OAuth access token
- `google_refresh_token` - OAuth refresh token  
- `google_token_expires_at` - Token expiration timestamp

## Security Features

- OAuth 2.0 flow for secure authentication
- Tokens stored as encrypted text fields
- Automatic token expiration handling
- Secure redirect URIs validation

## Usage

1. **Sign In**: Users sign in with Google using the "Sign in with Google" button
2. **Access Calendar**: Navigate to the Calendar page via the navigation menu or dashboard
3. **View Events**: See upcoming events for the next 30 days
4. **Event Details**: Click on events or use "View in Google" to open in Google Calendar

## Troubleshooting

### Common Issues

1. **"Please connect your Google account"**
   - User needs to sign in with Google first
   - Ensure Google OAuth is properly configured

2. **"Your Google session has expired"**
   - User needs to re-authenticate with Google
   - This happens automatically when accessing the calendar

3. **"Failed to fetch calendar events"**
   - Check Google Calendar API is enabled
   - Verify OAuth credentials are correct
   - Check application logs for detailed error messages

### Debug Mode

Enable debug logging in your `.env`:

```env
LOG_LEVEL=debug
```

## API Scopes

The application requests the following Google API scopes:

- `email` - User's email address
- `profile` - Basic profile information  
- `https://www.googleapis.com/auth/calendar.readonly` - Read-only access to Google Calendar

## Future Enhancements

- Add calendar event creation
- Calendar view options (month, week, day)
- Event reminders and notifications
- Calendar sharing capabilities
- Integration with other Google services
