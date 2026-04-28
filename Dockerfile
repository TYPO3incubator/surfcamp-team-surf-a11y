ARG PLAYWRIGHT_IMAGE_VERSION="v1.59.1-noble"
ARG PLAYWRIGHT_NPM_VERSION="1.59.1"
ARG PLAYWRIGHT_AXE_CORE_VERSION="4.11.1"

FROM mcr.microsoft.com/playwright:${PLAYWRIGHT_IMAGE_VERSION} AS base
LABEL authors="ckulks"
WORKDIR /scanner

COPY package*.json ./
RUN npm install playwright@${PLAYWRIGHT_NPM_VERSION} \
    && npm install @axe-core/playwright@${PLAYWRIGHT_AXE_CORE_VERSION}

COPY Resources/Public/JavaScript/axe-core-server.js ./

EXPOSE 3000
ENTRYPOINT ["node", "axe-core-server.js"]