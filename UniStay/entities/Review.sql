{
  "name": "Review",
  "type": "object",
  "properties": {
    "listing_id": {
      "type": "string",
      "description": "ID of the listing being reviewed"
    },
    "listing_title": {
      "type": "string",
      "description": "Title of the listing"
    },
    "reviewer_email": {
      "type": "string",
      "description": "Email of reviewer"
    },
    "reviewer_name": {
      "type": "string",
      "description": "Name of reviewer"
    },
    "rating": {
      "type": "number",
      "description": "Rating 1-5"
    },
    "comment": {
      "type": "string",
      "description": "Review comment"
    },
    "landlord_email": {
      "type": "string",
      "description": "Email of the landlord"
    }
  },
  "required": [
    "listing_id",
    "rating",
    "comment"
  ]
}