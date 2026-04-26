{
  "name": "Inquiry",
  "type": "object",
  "properties": {
    "listing_id": {
      "type": "string",
      "description": "ID of the listing"
    },
    "listing_title": {
      "type": "string",
      "description": "Title of the listing for display"
    },
    "student_email": {
      "type": "string",
      "description": "Student email"
    },
    "student_name": {
      "type": "string",
      "description": "Student name"
    },
    "landlord_email": {
      "type": "string",
      "description": "Landlord email"
    },
    "message": {
      "type": "string",
      "description": "Inquiry message"
    },
    "inquiry_type": {
      "type": "string",
      "enum": [
        "general",
        "viewing_request",
        "booking_request"
      ],
      "default": "general",
      "description": "Type of inquiry"
    },
    "status": {
      "type": "string",
      "enum": [
        "pending",
        "replied",
        "closed"
      ],
      "default": "pending",
      "description": "Inquiry status"
    },
    "reply": {
      "type": "string",
      "description": "Landlord reply"
    }
  },
  "required": [
    "listing_id",
    "message"
  ]
}