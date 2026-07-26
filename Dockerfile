# Container Definition for restaurant-pos-symfony-twig-v149
FROM alpine:3.19
RUN apk add --no-cache bash curl
WORKDIR /app
COPY . /app
CMD ["echo", "restaurant-pos-symfony-twig-v149 operational container active"]
