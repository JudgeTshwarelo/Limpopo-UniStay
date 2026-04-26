{
  "name": "Report",
  "type": "object",
  "properties": {
    "listing_id": {
      "type": "string",
      "description": "ID of the reported listing"
    },
    "listing_title": {
      "type": "string",
      "description": "Title of the reported listing"
    },
    "reporter_email": {
      "type": "string",
      "description": "Email of person reporting"
    },
    "reason": {
      "type": "string",
      "enum": [
        "scam",
        "fake_photos",
        "incorrect_info",
        "already_occupied",
        "harassment",
        "other"
      ],
      "description": "Reason for report"
    },
    "details": {
      "type": "string",
      "description": "Additional details"
    },
    "status": {
      "type": "string",
      "enum": [
        "pending",
        "reviewed",
        "resolved",
        "dismissed"
      ],
      "default": "pending",
      "description": "Report status"
    },
    "admin_notes": {
      "type": "string",
      "description": "Admin response notes"
    }
  },
  "required": [
    "listing_id",
    "reason",
    "details"
  ]
}