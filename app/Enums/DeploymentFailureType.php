<?php

namespace App\Enums;

enum DeploymentFailureType: string
{
    case BUILD_ERROR = 'build_error';
    case IMAGE_PULL_ERROR = 'image_pull_error';
    case ENVIRONMENT_ERROR = 'environment_error';
    case SERVER_CONNECTION_ERROR = 'server_connection_error';
    case NETWORK_ERROR = 'network_error';
    case PERMISSION_ERROR = 'permission_error';
    case RESOURCE_EXHAUSTED = 'resource_exhausted';
    case CONFIGURATION_ERROR = 'configuration_error';
    case TIMEOUT_ERROR = 'timeout_error';
    case UNKNOWN = 'unknown';
    case ANALYZING = 'analyzing';
    case NO_LOGS = 'no_logs';

    public function label(): string
    {
        return match ($this) {
            self::BUILD_ERROR => '构建失败',
            self::IMAGE_PULL_ERROR => '镜像拉取失败',
            self::ENVIRONMENT_ERROR => '环境变量问题',
            self::SERVER_CONNECTION_ERROR => '服务器连接异常',
            self::NETWORK_ERROR => '网络连接问题',
            self::PERMISSION_ERROR => '权限问题',
            self::RESOURCE_EXHAUSTED => '资源不足',
            self::CONFIGURATION_ERROR => '配置错误',
            self::TIMEOUT_ERROR => '操作超时',
            self::UNKNOWN => '无法识别具体原因',
            self::ANALYZING => '正在分析失败原因...',
            self::NO_LOGS => '暂无日志信息',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::BUILD_ERROR => '🔨',
            self::IMAGE_PULL_ERROR => '📦',
            self::ENVIRONMENT_ERROR => '⚙️',
            self::SERVER_CONNECTION_ERROR => '🔌',
            self::NETWORK_ERROR => '🌐',
            self::PERMISSION_ERROR => '🔒',
            self::RESOURCE_EXHAUSTED => '💾',
            self::CONFIGURATION_ERROR => '📋',
            self::TIMEOUT_ERROR => '⏱️',
            self::UNKNOWN => '❓',
            self::ANALYZING => '⏳',
            self::NO_LOGS => '📭',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::BUILD_ERROR => 'bg-orange-100 text-orange-800 dark:bg-orange-500/20 dark:text-orange-300',
            self::IMAGE_PULL_ERROR => 'bg-blue-100 text-blue-800 dark:bg-blue-500/20 dark:text-blue-300',
            self::ENVIRONMENT_ERROR => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-500/20 dark:text-yellow-300',
            self::SERVER_CONNECTION_ERROR => 'bg-red-100 text-red-800 dark:bg-red-500/20 dark:text-red-300',
            self::NETWORK_ERROR => 'bg-purple-100 text-purple-800 dark:bg-purple-500/20 dark:text-purple-300',
            self::PERMISSION_ERROR => 'bg-pink-100 text-pink-800 dark:bg-pink-500/20 dark:text-pink-300',
            self::RESOURCE_EXHAUSTED => 'bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300',
            self::CONFIGURATION_ERROR => 'bg-cyan-100 text-cyan-800 dark:bg-cyan-500/20 dark:text-cyan-300',
            self::TIMEOUT_ERROR => 'bg-rose-100 text-rose-800 dark:bg-rose-500/20 dark:text-rose-300',
            self::UNKNOWN => 'bg-gray-100 text-gray-800 dark:bg-gray-500/20 dark:text-gray-300',
            self::ANALYZING => 'bg-blue-100 text-blue-800 dark:bg-blue-500/20 dark:text-blue-300',
            self::NO_LOGS => 'bg-gray-100 text-gray-600 dark:bg-gray-500/20 dark:text-gray-400',
        };
    }

    public function isFinal(): bool
    {
        return match ($this) {
            self::ANALYZING,
            self::NO_LOGS => false,
            default => true,
        };
    }

    public function suggestedActions(): array
    {
        return match ($this) {
            self::BUILD_ERROR => [
                'type' => 'build',
                'title' => '检查构建配置',
                'actions' => [
                    '检查 Dockerfile 语法是否正确',
                    '验证构建命令和参数',
                    '检查 .dockerignore 配置',
                    '查看构建日志中的具体错误行',
                ],
                'quickLinks' => [
                    ['label' => '重新部署', 'action' => 'redeploy'],
                ],
            ],
            self::IMAGE_PULL_ERROR => [
                'type' => 'image',
                'title' => '检查镜像配置',
                'actions' => [
                    '验证镜像地址是否正确',
                    '检查镜像标签是否存在',
                    '确认私有镜像仓库凭据',
                    '测试服务器是否能访问镜像仓库',
                ],
                'quickLinks' => [
                    ['label' => '检查服务器连接', 'action' => 'checkServer'],
                    ['label' => '重新部署', 'action' => 'redeploy'],
                ],
            ],
            self::ENVIRONMENT_ERROR => [
                'type' => 'environment',
                'title' => '检查环境变量',
                'actions' => [
                    '核对必需的环境变量是否已配置',
                    '检查环境变量值的格式是否正确',
                    '验证敏感变量是否已正确加密',
                    '检查预览环境变量配置（如适用）',
                ],
                'quickLinks' => [
                    ['label' => '编辑环境变量', 'action' => 'editEnvironment'],
                    ['label' => '重新部署', 'action' => 'redeploy'],
                ],
            ],
            self::SERVER_CONNECTION_ERROR => [
                'type' => 'server',
                'title' => '检查服务器连接',
                'actions' => [
                    '验证服务器 IP 地址和端口',
                    '检查 SSH 密钥是否正确配置',
                    '确认服务器是否在线',
                    '测试 SSH 连接',
                    '检查防火墙规则',
                ],
                'quickLinks' => [
                    ['label' => '检查服务器状态', 'action' => 'checkServer'],
                    ['label' => '重新部署', 'action' => 'redeploy'],
                ],
            ],
            self::NETWORK_ERROR => [
                'type' => 'network',
                'title' => '检查网络配置',
                'actions' => [
                    '确认服务器网络连接正常',
                    '检查 DNS 解析是否正确',
                    '验证目标服务是否可访问',
                    '检查代理配置（如适用）',
                ],
                'quickLinks' => [
                    ['label' => '检查服务器状态', 'action' => 'checkServer'],
                    ['label' => '重新部署', 'action' => 'redeploy'],
                ],
            ],
            self::PERMISSION_ERROR => [
                'type' => 'permission',
                'title' => '检查权限配置',
                'actions' => [
                    '验证 SSH 用户权限',
                    '检查文件系统权限',
                    '确认 Docker 权限配置',
                    '验证私有仓库访问凭据',
                ],
                'quickLinks' => [
                    ['label' => '重新部署', 'action' => 'redeploy'],
                ],
            ],
            self::RESOURCE_EXHAUSTED => [
                'type' => 'resource',
                'title' => '检查服务器资源',
                'actions' => [
                    '检查服务器磁盘空间',
                    '验证内存使用情况',
                    '确认 CPU 负载',
                    '检查 Docker 资源限制',
                ],
                'quickLinks' => [
                    ['label' => '查看服务器指标', 'action' => 'serverMetrics'],
                    ['label' => '重新部署', 'action' => 'redeploy'],
                ],
            ],
            self::CONFIGURATION_ERROR => [
                'type' => 'configuration',
                'title' => '检查应用配置',
                'actions' => [
                    '核对应用设置',
                    '检查构建包配置',
                    '验证端口映射配置',
                    '确认健康检查设置',
                ],
                'quickLinks' => [
                    ['label' => '编辑应用配置', 'action' => 'editApplication'],
                    ['label' => '重新部署', 'action' => 'redeploy'],
                ],
            ],
            self::TIMEOUT_ERROR => [
                'type' => 'timeout',
                'title' => '检查超时配置',
                'actions' => [
                    '考虑增加构建超时时间',
                    '检查服务器响应速度',
                    '验证网络连接稳定性',
                    '确认外部服务响应时间',
                ],
                'quickLinks' => [
                    ['label' => '重新部署', 'action' => 'redeploy'],
                ],
            ],
            self::UNKNOWN => [
                'type' => 'unknown',
                'title' => '查看详细日志',
                'actions' => [
                    '仔细阅读完整部署日志',
                    '搜索日志中的错误关键词',
                    '检查服务器系统日志',
                    '尝试重新部署',
                ],
                'quickLinks' => [
                    ['label' => '重新部署', 'action' => 'redeploy'],
                ],
            ],
            self::ANALYZING => [
                'type' => 'analyzing',
                'title' => '正在收集日志信息',
                'actions' => [
                    '等待日志完全加载',
                    '如果持续显示此状态，请刷新页面',
                ],
                'quickLinks' => [],
            ],
            self::NO_LOGS => [
                'type' => 'no_logs',
                'title' => '暂无日志信息',
                'actions' => [
                    '部署可能在日志记录开始前已失败',
                    '检查服务器连接状态',
                    '尝试重新部署',
                ],
                'quickLinks' => [
                    ['label' => '检查服务器状态', 'action' => 'checkServer'],
                    ['label' => '重新部署', 'action' => 'redeploy'],
                ],
            ],
        };
    }

    public static function patterns(): array
    {
        return [
            self::BUILD_ERROR->value => [
                'patterns' => [
                    '/build.*failed/i',
                    '/dockerfile.*error/i',
                    '/error.*building/i',
                    '/step.*failed/i',
                    '/no such file or directory/i',
                    '/permission denied.*build/i',
                    '/syntax error/i',
                    '/run.*failed/i',
                    '/buildkit.*error/i',
                    '/could not build/i',
                    '/buildx.*error/i',
                    '/npm.*err/i',
                    '/yarn.*error/i',
                    '/npm.*install.*failed/i',
                    '/composer.*install.*failed/i',
                    '/pip.*install.*failed/i',
                    '/module not found/i',
                    '/cannot find module/i',
                    '/failed to compile/i',
                    '/build.*failed/i',
                    '/exit code 1/i',
                    '/non-zero exit/i',
                    '/gcc.*error/i',
                    '/make.*error/i',
                    '/go build.*failed/i',
                    '/cargo build.*failed/i',
                    '/bundler.*error/i',
                    '/gem install.*failed/i',
                ],
                'priority' => 80,
            ],
            self::IMAGE_PULL_ERROR->value => [
                'patterns' => [
                    '/pull.*failed/i',
                    '/image.*not found/i',
                    '/manifest.*unknown/i',
                    '/manifest.*invalid/i',
                    '/authentication required/i',
                    '/unauthorized/i',
                    '/forbidden/i',
                    '/repository.*not found/i',
                    '/tag.*not found/i',
                    '/cannot.*pull/i',
                    '/pull access denied/i',
                    '/registry.*error/i',
                    '/denied.*access to.*repository/i',
                    '/unauthorized.*authentication/i',
                    '/image.*pull.*backoff/i',
                    '/errimagepull/i',
                    '/errimageneverpull/i',
                ],
                'priority' => 85,
            ],
            self::ENVIRONMENT_ERROR->value => [
                'patterns' => [
                    '/env.*not.*set/i',
                    '/environment.*variable.*miss/i',
                    '/missing.*env/i',
                    '/env.*required/i',
                    '/secret.*not found/i',
                    '/variable.*not found/i',
                    '/config.*missing/i',
                    '/env.*error/i',
                    '/cannot find.*env/i',
                    '/environment.*error/i',
                    '/process\.env\.[a-z_]+.*not.*defined/i',
                    '/referenceerror.*process\.env/i',
                    '/keyerror.*os\.environ/i',
                    '/required.*environment/i',
                    '/env.*variable.*missing/i',
                    '/not.*found.*environment/i',
                    '/process\.env\..*is (undefined|not defined)/i',
                    '/environment.*not.*configured/i',
                    '/missing.*secret/i',
                    '/env.*undefined/i',
                ],
                'priority' => 75,
            ],
            self::SERVER_CONNECTION_ERROR->value => [
                'patterns' => [
                    '/connection refused/i',
                    '/connection timed out/i',
                    '/connection reset/i',
                    '/network is unreachable/i',
                    '/host is down/i',
                    '/no route to host/i',
                    '/ssh.*error/i',
                    '/could not connect/i',
                    '/failed to connect/i',
                    '/server.*unreachable/i',
                    '/ssh.*timeout/i',
                    '/ssh.*refused/i',
                    '/ssh_exchange_identification/i',
                    '/host key verification failed/i',
                    '/permission denied.*publickey/i',
                    '/permission denied.*password/i',
                    '/connection closed by remote host/i',
                    '/could not resolve hostname/i',
                    '/kex_exchange_identification/i',
                    '/ssh.*authentication.*failed/i',
                    '/error.*connecting.*server/i',
                    '/failed.*ssh.*connection/i',
                    '/unable to connect.*ssh/i',
                    '/ssh.*connection.*error/i',
                ],
                'priority' => 90,
            ],
            self::NETWORK_ERROR->value => [
                'patterns' => [
                    '/dns.*error/i',
                    '/name.*not resolved/i',
                    '/resolve.*failed/i',
                    '/network.*error/i',
                    '/timeout.*network/i',
                    '/proxy.*error/i',
                    '/curl.*error/i',
                    '/wget.*error/i',
                    '/unreachable/i',
                    '/getaddrinfo.*failed/i',
                    '/name or service not known/i',
                    '/temporary failure in name resolution/i',
                    '/cannot.*resolve/i',
                    '/resolv.*error/i',
                ],
                'priority' => 70,
            ],
            self::PERMISSION_ERROR->value => [
                'patterns' => [
                    '/permission denied/i',
                    '/access denied/i',
                    '/forbidden/i',
                    '/not.*authorized/i',
                    '/insufficient.*permission/i',
                    '/cannot write/i',
                    '/read-only.*filesystem/i',
                    '/sudo.*error/i',
                    '/eacces/i',
                    '/operation not permitted/i',
                    '/chmod.*error/i',
                    '/chown.*error/i',
                ],
                'priority' => 80,
            ],
            self::RESOURCE_EXHAUSTED->value => [
                'patterns' => [
                    '/no space left/i',
                    '/out of memory/i',
                    '/memory.*exhausted/i',
                    '/disk.*full/i',
                    '/resource.*limit/i',
                    '/too many.*open/i',
                    '/cpu.*limit/i',
                    '/no.*space/i',
                    '/enospc/i',
                    '/nomem/i',
                    '/resource temporarily unavailable/i',
                    '/fork.*cannot allocate memory/i',
                    '/docker.*no space/i',
                    '/no space left on device/i',
                ],
                'priority' => 85,
            ],
            self::CONFIGURATION_ERROR->value => [
                'patterns' => [
                    '/invalid.*config/i',
                    '/config.*error/i',
                    '/invalid.*value/i',
                    '/parse.*error/i',
                    '/syntax.*error/i',
                    '/validation.*failed/i',
                    '/invalid.*port/i',
                    '/invalid.*url/i',
                    '/yaml.*error/i',
                    '/json.*parse.*error/i',
                    '/toml.*error/i',
                    '/malformed.*config/i',
                    '/unexpected token/i',
                    '/expected.*but found/i',
                ],
                'priority' => 65,
            ],
            self::TIMEOUT_ERROR->value => [
                'patterns' => [
                    '/timeout.*exceeded/i',
                    '/exceeded.*timeout/i',
                    '/operation.*timed out/i',
                    '/deadline exceeded/i',
                    '/context deadline/i',
                    '/build.*timeout/i',
                    '/took too long/i',
                    '/execution time.*exceeded/i',
                    '/max execution time/i',
                    '/read.*timeout/i',
                    '/connect.*timeout/i',
                    '/request.*timeout/i',
                    '/408.*timeout/i',
                    '/504.*gateway.*timeout/i',
                ],
                'priority' => 75,
            ],
        ];
    }

    public static function errorKeywords(): array
    {
        return [
            'error',
            'failed',
            'fatal',
            'exception',
            'critical',
            'panic',
            'denied',
            'refused',
            'timeout',
            'cannot',
            'unable',
            'not found',
            'missing',
            'invalid',
            'npm ERR',
            'Traceback',
            'stack trace',
            'Stack trace',
            'throw',
            'threw',
        ];
    }

    public static function analyzeFromLogs(string $logs): self
    {
        $patterns = self::patterns();
        $matchedTypes = [];

        foreach ($patterns as $type => $config) {
            foreach ($config['patterns'] as $pattern) {
                if (preg_match($pattern, $logs)) {
                    $matchedTypes[$type] = $config['priority'];
                    break;
                }
            }
        }

        if (empty($matchedTypes)) {
            return self::UNKNOWN;
        }

        arsort($matchedTypes);
        $highestPriorityType = array_key_first($matchedTypes);

        return self::from($highestPriorityType);
    }

    public static function findErrorLines(array $logLines): array
    {
        $keywords = self::errorKeywords();
        $errorLines = [];

        foreach ($logLines as $index => $line) {
            $lineContent = $line['line'] ?? '';
            $isStderr = $line['stderr'] ?? false;

            if ($isStderr) {
                $errorLines[] = [
                    'index' => $index,
                    'line' => $lineContent,
                    'type' => 'stderr',
                    'timestamp' => $line['timestamp'] ?? '',
                ];
                continue;
            }

            foreach ($keywords as $keyword) {
                if (stripos($lineContent, $keyword) !== false) {
                    $errorLines[] = [
                        'index' => $index,
                        'line' => $lineContent,
                        'type' => 'keyword_match',
                        'keyword' => $keyword,
                        'timestamp' => $line['timestamp'] ?? '',
                    ];
                    break;
                }
            }
        }

        return $errorLines;
    }
}
