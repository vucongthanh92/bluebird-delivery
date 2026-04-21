#!/usr/bin/env php
<?php

/**
 * Convert OpenAPI YAML to Markdown for Notion
 * 
 * Usage: php scripts/openapi-to-markdown.php
 * Output: storage/app/scribe/api-documentation.md
 */

require __DIR__ . '/../vendor/autoload.php';

use Symfony\Component\Yaml\Yaml;

$openApiPath = __DIR__ . '/../storage/app/scribe/openapi.yaml';
$outputPath = __DIR__ . '/../storage/app/scribe/api-documentation.md';

if (!file_exists($openApiPath)) {
    echo "Error: OpenAPI file not found at $openApiPath\n";
    echo "Run 'php artisan scribe:generate' first.\n";
    exit(1);
}

$spec = Yaml::parseFile($openApiPath);

$markdown = [];

// Header
$markdown[] = "# " . ($spec['info']['title'] ?? 'API Documentation');
$markdown[] = "";
if (!empty($spec['info']['description'])) {
    $markdown[] = $spec['info']['description'];
    $markdown[] = "";
}
$markdown[] = "**Base URL:** `" . ($spec['servers'][0]['url'] ?? 'http://localhost') . "`";
$markdown[] = "";
$markdown[] = "---";
$markdown[] = "";

// Authentication
if (!empty($spec['components']['securitySchemes'])) {
    $markdown[] = "## Authentication";
    $markdown[] = "";
    foreach ($spec['components']['securitySchemes'] as $name => $scheme) {
        $markdown[] = "**Type:** " . ucfirst($scheme['type'] ?? 'unknown');
        if (isset($scheme['scheme'])) {
            $markdown[] = "**Scheme:** " . ucfirst($scheme['scheme']);
        }
        if (isset($scheme['description'])) {
            $markdown[] = "";
            $markdown[] = $scheme['description'];
        }
    }
    $markdown[] = "";
    $markdown[] = "---";
    $markdown[] = "";
}

// Group endpoints by tag
$endpointsByTag = [];
foreach ($spec['paths'] ?? [] as $path => $methods) {
    foreach ($methods as $method => $endpoint) {
        if (!is_array($endpoint)) continue;
        
        $tags = $endpoint['tags'] ?? ['Other'];
        foreach ($tags as $tag) {
            if (!isset($endpointsByTag[$tag])) {
                $endpointsByTag[$tag] = [];
            }
            $endpointsByTag[$tag][] = [
                'path' => $path,
                'method' => strtoupper($method),
                'data' => $endpoint,
            ];
        }
    }
}

// Get tag descriptions
$tagDescriptions = [];
foreach ($spec['tags'] ?? [] as $tag) {
    $tagDescriptions[$tag['name']] = $tag['description'] ?? '';
}

// Output endpoints by group
foreach ($endpointsByTag as $tagName => $endpoints) {
    $markdown[] = "## $tagName";
    $markdown[] = "";
    
    if (!empty($tagDescriptions[$tagName])) {
        $markdown[] = trim($tagDescriptions[$tagName]);
        $markdown[] = "";
    }
    
    foreach ($endpoints as $ep) {
        $title = $ep['data']['summary'] ?? $ep['method'] . ' ' . $ep['path'];
        $markdown[] = "### $title";
        $markdown[] = "";
        $markdown[] = "`{$ep['method']} {$ep['path']}`";
        $markdown[] = "";
        
        if (!empty($ep['data']['description'])) {
            $markdown[] = $ep['data']['description'];
            $markdown[] = "";
        }
        
        // Authentication
        $isAuth = !empty($ep['data']['security']) || !empty($spec['security']);
        if ($isAuth) {
            $markdown[] = "🔐 **Requires Authentication**";
            $markdown[] = "";
        }
        
        // Parameters
        $params = $ep['data']['parameters'] ?? [];
        if (!empty($params)) {
            $markdown[] = "#### Parameters";
            $markdown[] = "";
            $markdown[] = "| Name | In | Type | Required | Description |";
            $markdown[] = "|------|------|------|----------|-------------|";
            foreach ($params as $param) {
                $name = $param['name'] ?? '';
                $in = $param['in'] ?? '';
                $type = $param['schema']['type'] ?? 'string';
                $required = ($param['required'] ?? false) ? 'Yes' : 'No';
                $desc = $param['description'] ?? '';
                $markdown[] = "| `$name` | $in | $type | $required | $desc |";
            }
            $markdown[] = "";
        }
        
        // Request Body
        $requestBody = $ep['data']['requestBody'] ?? null;
        if ($requestBody) {
            $markdown[] = "#### Request Body";
            $markdown[] = "";
            
            foreach ($requestBody['content'] ?? [] as $contentType => $content) {
                $markdown[] = "**Content-Type:** `$contentType`";
                $markdown[] = "";
                
                $properties = $content['schema']['properties'] ?? [];
                $required = $content['schema']['required'] ?? [];
                
                if (!empty($properties)) {
                    $markdown[] = "| Field | Type | Required | Description |";
                    $markdown[] = "|-------|------|----------|-------------|";
                    foreach ($properties as $propName => $prop) {
                        $type = $prop['type'] ?? 'string';
                        $isRequired = in_array($propName, $required) ? 'Yes' : 'No';
                        $desc = $prop['description'] ?? '';
                        if (!empty($prop['example'])) {
                            $desc .= " Example: `" . json_encode($prop['example']) . "`";
                        }
                        $markdown[] = "| `$propName` | $type | $isRequired | $desc |";
                    }
                    $markdown[] = "";
                }
                
                // Example
                if (!empty($content['schema']['example'])) {
                    $markdown[] = "**Example:**";
                    $markdown[] = "```json";
                    $markdown[] = json_encode($content['schema']['example'], JSON_PRETTY_PRINT);
                    $markdown[] = "```";
                    $markdown[] = "";
                }
            }
        }
        
        // Responses
        $responses = $ep['data']['responses'] ?? [];
        if (!empty($responses)) {
            $markdown[] = "#### Responses";
            $markdown[] = "";
            
            foreach ($responses as $statusCode => $response) {
                $desc = $response['description'] ?? '';
                $markdown[] = "**$statusCode** - $desc";
                $markdown[] = "";
                
                foreach ($response['content'] ?? [] as $contentType => $content) {
                    if (!empty($content['schema']['example'])) {
                        $markdown[] = "```json";
                        $example = $content['schema']['example'];
                        if (is_array($example)) {
                            $markdown[] = json_encode($example, JSON_PRETTY_PRINT);
                        } else {
                            $markdown[] = $example;
                        }
                        $markdown[] = "```";
                        $markdown[] = "";
                    }
                }
            }
        }
        
        $markdown[] = "---";
        $markdown[] = "";
    }
}

// Footer
$markdown[] = "";
$markdown[] = "---";
$markdown[] = "*Generated on " . date('Y-m-d H:i:s') . "*";

// Write output
$content = implode("\n", $markdown);
file_put_contents($outputPath, $content);

echo "✅ Markdown documentation generated!\n";
echo "📄 Output: $outputPath\n";
echo "📊 Total endpoints: " . array_sum(array_map('count', $endpointsByTag)) . "\n";
echo "\n";
echo "You can now import this file into Notion:\n";
echo "1. Open Notion\n";
echo "2. Create a new page\n";
echo "3. Click '...' menu > Import > Markdown\n";
echo "4. Select the file: storage/app/scribe/api-documentation.md\n";
