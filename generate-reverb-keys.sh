#!/bin/bash

echo "🔑 Generating Reverb Keys for Railway Deployment"
echo "================================================"
echo ""

# Generate random keys
APP_KEY=$(openssl rand -base64 32)
REVERB_APP_KEY=$(openssl rand -base64 32)
REVERB_APP_SECRET=$(openssl rand -base64 32)

echo "Copy these to Railway Environment Variables:"
echo ""
echo "REVERB_APP_ID=hr-genie"
echo "REVERB_APP_KEY=$REVERB_APP_KEY"
echo "REVERB_APP_SECRET=$REVERB_APP_SECRET"
echo ""
echo "If you need APP_KEY:"
echo "APP_KEY=base64:$APP_KEY"
echo ""
echo "✅ Done! Add these to Railway Dashboard → Variables"
