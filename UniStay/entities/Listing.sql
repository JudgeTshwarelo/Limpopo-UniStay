{
  "name": "Listing",
  "type": "object",
  "properties": {
    "title": {
      "type": "string",
      "description": "Property title"
    },
    "description": {
      "type": "string",
      "description": "Detailed property description"
    },
    "price_per_month": {
      "type": "number",
      "description": "Monthly rent in ZAR"
    },
    "room_type": {
      "type": "string",
      "enum": [
        "single_room",
        "shared_room",
        "apartment",
        "bachelor_flat",
        "cottage"
      ],
      "description": "Type of accommodation"
    },
    "university": {
      "type": "string",
      "enum": [
        "University of Limpopo",
        "University of Venda",
        "University of Johannesburg"
      ],
      "description": "Nearest university"
    },
    "distance_from_campus": {
      "type": "number",
      "description": "Distance from campus in km"
    },
    "address": {
      "type": "string",
      "description": "Property address"
    },
    "latitude": {
      "type": "number",
      "description": "Latitude coordinate"
    },
    "longitude": {
      "type": "number",
      "description": "Longitude coordinate"
    },
    "photos": {
      "type": "array",
      "items": {
        "type": "string"
      },
      "description": "Photo URLs"
    },
    "amenities": {
      "type": "array",
      "items": {
        "type": "string"
      },
      "description": "Available amenities"
    },
    "availability_status": {
      "type": "string",
      "enum": [
        "available",
        "occupied",
        "reserved"
      ],
      "default": "available",
      "description": "Current availability"
    },
    "verification_status": {
      "type": "string",
      "enum": [
        "pending",
        "verified",
        "rejected"
      ],
      "default": "pending",
      "description": "Verification status"
    },
    "verification_notes": {
      "type": "string",
      "description": "Admin notes on verification"
    },
    "landlord_name": {
      "type": "string",
      "description": "Landlord display name"
    },
    "landlord_email": {
      "type": "string",
      "description": "Landlord email"
    },
    "landlord_phone": {
      "type": "string",
      "description": "Landlord phone number"
    },
    "proof_of_ownership_url": {
      "type": "string",
      "description": "Uploaded proof of ownership document"
    },
    "max_occupants": {
      "type": "number",
      "description": "Maximum number of occupants"
    },
    "rules": {
      "type": "string",
      "description": "House rules"
    }
  },
  "required": [
    "title",
    "price_per_month",
    "room_type",
    "university"
  ]
}