#!/bin/bash
file=$1
if [ -z "$file" ]; then
  echo "Usage: $0 <env_file>"
  exit 1
fi

sed -e 's/\"/\\\"/g' -e 's/^/"/' -e 's/=/":"/' -e 's/$/",/' -e 's/^\"\",$//' $1 > .env.json.tmp
echo '{' > .env.json
cat .env.json.tmp >> .env.json
echo '}' >> .env.json
rm .env.json.tmp
