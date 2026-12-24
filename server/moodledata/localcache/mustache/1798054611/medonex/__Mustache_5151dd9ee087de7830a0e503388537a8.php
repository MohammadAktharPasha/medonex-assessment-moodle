<?php

class __Mustache_5151dd9ee087de7830a0e503388537a8 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $value = $context->find('show_php_security_notice');
        $buffer .= $this->sectionAcfab8adcb59ea1c227cac0d901836f7($context, $indent, $value);
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-hero">
';
        $buffer .= $indent . '    <div class="kopere_dashboard-hero-left">
';
        $buffer .= $indent . '        <div class="kopere_dashboard-hero-icon">
';
        $buffer .= $indent . '            ';
        $value = $context->find('pix');
        $buffer .= $this->sectionD665f7e97c92cf6862ae09996a027692($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '        <div>
';
        $buffer .= $indent . '            <div class="kopere_dashboard-hero-title">
';
        $buffer .= $indent . '                ';
        $value = $context->find('str');
        $buffer .= $this->section57ffaed30a48d75c7e1be47f3a8e9cc0($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '            <div class="kopere_dashboard-hero-desc">
';
        $buffer .= $indent . '                ';
        $value = $context->find('str');
        $buffer .= $this->section7f314bba40829046cc07d06487a4664d($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '            </div>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <div class="kopere_dashboard-hero-illu" aria-hidden="true">
';
        $buffer .= $indent . '        <svg viewBox="0 0 520 140" role="img">
';
        $buffer .= $indent . '            <rect x="0" y="0" width="520" height="140" rx="16" ry="16" fill="rgba(0,0,0,.02)"></rect>
';
        $buffer .= $indent . '            <rect x="285" y="18" width="210" height="104" rx="12" fill="rgba(0,188,212,.16)"></rect>
';
        $buffer .= $indent . '            <rect x="305" y="38" width="60" height="60" rx="10" fill="rgba(21,54,95,.35)"></rect>
';
        $buffer .= $indent . '            <rect x="375" y="38" width="96" height="12" rx="6" fill="rgba(21,54,95,.25)"></rect>
';
        $buffer .= $indent . '            <rect x="375" y="58" width="76" height="12" rx="6" fill="rgba(21,54,95,.18)"></rect>
';
        $buffer .= $indent . '            <rect x="375" y="78" width="88" height="12" rx="6" fill="rgba(21,54,95,.14)"></rect>
';
        $buffer .= $indent . '            <circle cx="120" cy="70" r="34" fill="rgba(21,54,95,.18)"></circle>
';
        $buffer .= $indent . '            <circle cx="160" cy="55" r="14" fill="rgba(0,188,212,.28)"></circle>
';
        $buffer .= $indent . '            <circle cx="160" cy="85" r="14" fill="rgba(243,156,18,.28)"></circle>
';
        $buffer .= $indent . '        </svg>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-kpis">
';
        $value = $context->find('kpis');
        $buffer .= $this->section9e92b8f8c9a0d36278a9aa0eb97dcfe8($context, $indent, $value);
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-charts">
';
        $buffer .= $indent . '    <div class="kopere_dashboard-card">
';
        $buffer .= $indent . '        <div class="kopere_dashboard-card-title">';
        $value = $context->find('str');
        $buffer .= $this->sectionC4ea9d69d0f5d4d13be05634c5557b1a($context, $indent, $value);
        $buffer .= '</div>
';
        $buffer .= $indent . '        <div class="kopere_dashboard-chartwrap">
';
        $buffer .= $indent . '            <canvas id="kopere_dashboard-line" height="180" style="width: 100%;"></canvas>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '        <script type="application/json" id="kopere_dashboard-line-data">';
        $value = $this->resolveValue($context->find('linejson'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</script>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <div class="kopere_dashboard-card">
';
        $buffer .= $indent . '        <div class="kopere_dashboard-card-title">';
        $value = $context->find('str');
        $buffer .= $this->section2ffaef1f98f034a0b377f923e98ae453($context, $indent, $value);
        $buffer .= '</div>
';
        $buffer .= $indent . '        <div class="kopere_dashboard-chartwrap kopere_dashboard-chartwrap-center">
';
        $buffer .= $indent . '            <canvas id="kopere_dashboard-donut" width="280" height="180"></canvas>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '        <div class="kopere_dashboard-legend" id="kopere_dashboard-donut-legend"></div>
';
        $buffer .= $indent . '        <script type="application/json" id="kopere_dashboard-donut-data">';
        $value = $this->resolveValue($context->find('donutjson'), $context);
        $buffer .= ($value === null ? '' : $value);
        $buffer .= '</script>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card">
';
        $buffer .= $indent . '    <div class="kopere_dashboard-card-title">';
        $value = $context->find('str');
        $buffer .= $this->sectionB9f1c06f0a53b42338ab123abfde30be($context, $indent, $value);
        $buffer .= '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '    <table class="table table-striped kopere_dashboard-card-table">
';
        $buffer .= $indent . '        <thead>
';
        $buffer .= $indent . '        <tr>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->sectionA4b702154102aaaa21462d1978369d32($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->section0e280698ee1381288fd131195c7741f5($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '            <th>';
        $value = $context->find('str');
        $buffer .= $this->sectionBdf265ea14a730d03be2dcaf46345da1($context, $indent, $value);
        $buffer .= '</th>
';
        $buffer .= $indent . '        </tr>
';
        $buffer .= $indent . '        </thead>
';
        $buffer .= $indent . '        <tbody>
';
        $value = $context->find('auditrows');
        $buffer .= $this->sectionF23056c5cae02c0255c9890362159c8a($context, $indent, $value);
        $buffer .= $indent . '        </tbody>
';
        $buffer .= $indent . '    </table>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';

        return $buffer;
    }

    private function sectionAcfab8adcb59ea1c227cac0d901836f7(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
    {{> local_kopere_dashboard/php_security_notice}}
';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                if ($partial = $this->mustache->loadPartial('local_kopere_dashboard/php_security_notice')) {
                    $buffer .= $partial->renderInternal($context, $indent . '    ');
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD665f7e97c92cf6862ae09996a027692(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'home/welcome-icon, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'home/welcome-icon, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section57ffaed30a48d75c7e1be47f3a8e9cc0(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'welcome_title, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'welcome_title, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section7f314bba40829046cc07d06487a4664d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'welcome_desc, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'welcome_desc, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionBab894747b85bbddf386e1d346d16e35(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <a class="kopere_dashboard-kpi {{{style}}}" href="{{{url}}}">
                <div class="kopere_dashboard-kpi-title">{{{title}}}</div>
                <div class="kopere_dashboard-kpi-value">{{{value}}}</div>
                <div class="kopere_dashboard-kpi-sub">{{{subtitle}}}</div>
            </a>
        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            <a class="kopere_dashboard-kpi ';
                $value = $this->resolveValue($context->find('style'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '" href="';
                $value = $this->resolveValue($context->find('url'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '">
';
                $buffer .= $indent . '                <div class="kopere_dashboard-kpi-title">';
                $value = $this->resolveValue($context->find('title'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '                <div class="kopere_dashboard-kpi-value">';
                $value = $this->resolveValue($context->find('value'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '                <div class="kopere_dashboard-kpi-sub">';
                $value = $this->resolveValue($context->find('subtitle'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</div>
';
                $buffer .= $indent . '            </a>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9e92b8f8c9a0d36278a9aa0eb97dcfe8(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
        {{#hasurl}}
            <a class="kopere_dashboard-kpi {{{style}}}" href="{{{url}}}">
                <div class="kopere_dashboard-kpi-title">{{{title}}}</div>
                <div class="kopere_dashboard-kpi-value">{{{value}}}</div>
                <div class="kopere_dashboard-kpi-sub">{{{subtitle}}}</div>
            </a>
        {{/hasurl}}
        {{^hasurl}}
            <div class="kopere_dashboard-kpi {{{style}}}">
                <div class="kopere_dashboard-kpi-title">{{{title}}}</div>
                <div class="kopere_dashboard-kpi-value">{{{value}}}</div>
                <div class="kopere_dashboard-kpi-sub">{{{subtitle}}}</div>
            </div>
        {{/hasurl}}
    ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $value = $context->find('hasurl');
                $buffer .= $this->sectionBab894747b85bbddf386e1d346d16e35($context, $indent, $value);
                $value = $context->find('hasurl');
                if (empty($value)) {
                    
                    $buffer .= $indent . '            <div class="kopere_dashboard-kpi ';
                    $value = $this->resolveValue($context->find('style'), $context);
                    $buffer .= ($value === null ? '' : $value);
                    $buffer .= '">
';
                    $buffer .= $indent . '                <div class="kopere_dashboard-kpi-title">';
                    $value = $this->resolveValue($context->find('title'), $context);
                    $buffer .= ($value === null ? '' : $value);
                    $buffer .= '</div>
';
                    $buffer .= $indent . '                <div class="kopere_dashboard-kpi-value">';
                    $value = $this->resolveValue($context->find('value'), $context);
                    $buffer .= ($value === null ? '' : $value);
                    $buffer .= '</div>
';
                    $buffer .= $indent . '                <div class="kopere_dashboard-kpi-sub">';
                    $value = $this->resolveValue($context->find('subtitle'), $context);
                    $buffer .= ($value === null ? '' : $value);
                    $buffer .= '</div>
';
                    $buffer .= $indent . '            </div>
';
                }
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionC4ea9d69d0f5d4d13be05634c5557b1a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'chart_enrollments_title, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'chart_enrollments_title, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section2ffaef1f98f034a0b377f923e98ae453(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'chart_contracts_title, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'chart_contracts_title, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionB9f1c06f0a53b42338ab123abfde30be(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'audit_latest, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'audit_latest, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionA4b702154102aaaa21462d1978369d32(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'audit_user, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'audit_user, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section0e280698ee1381288fd131195c7741f5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'audit_action, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'audit_action, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionBdf265ea14a730d03be2dcaf46345da1(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'audit_time, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'audit_time, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionF23056c5cae02c0255c9890362159c8a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = '
            <tr>
                <td>{{{user}}}</td>
                <td>{{{action}}}</td>
                <td>{{{time}}}</td>
            </tr>
        ';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= $indent . '            <tr>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('user'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('action'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '                <td>';
                $value = $this->resolveValue($context->find('time'), $context);
                $buffer .= ($value === null ? '' : $value);
                $buffer .= '</td>
';
                $buffer .= $indent . '            </tr>
';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
