{
  "name": "Favorite",
  "type": "object",
  "properties": {
    "listing_id": {
      "type": "string",
      "description": "ID of the favorited listing"
    },
    "user_email": {
      "type": "string",
      "description": "Email of user who favorited"
    }
  },
  "required": [
    "listing_id",
    "user_email"
  ]
}