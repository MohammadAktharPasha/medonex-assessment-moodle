<?php

class __Mustache_36f437003dacbf19852d9e42387dd783 extends Mustache_Template
{
    private $lambdaHelper;

    public function renderInternal(Mustache_Context $context, $indent = '')
    {
        $this->lambdaHelper = new Mustache_LambdaHelper($this->mustache, $context);
        $buffer = '';

        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="card-body p-4 text-center">
';
        $buffer .= $indent . '    <p><img src="https://www.eduardokraus.com/logos/kopere_dashboard.svg" alt="Logo"></p>
';
        $buffer .= $indent . '</div>
';
        $buffer .= $indent . '
';
        $buffer .= $indent . '<div class="kopere_dashboard-card shadow-sm border-0 h-100">
';
        $buffer .= $indent . '    <div class="card-body p-4">
';
        $buffer .= $indent . '        <h4 class="h5 mb-3">';
        $value = $context->find('str');
        $buffer .= $this->section26c4549180529a99de5f316520f3353d($context, $indent, $value);
        $buffer .= '</h4>
';
        $buffer .= $indent . '        <p class="mb-0">';
        $value = $context->find('str');
        $buffer .= $this->section06518d88532ac6017c0e09a28f2584bf($context, $indent, $value);
        $buffer .= '</p>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '    <div class="card-body p-4">
';
        $buffer .= $indent . '        <h4 class="h5 mb-3">';
        $value = $context->find('str');
        $buffer .= $this->section9cf38b15e21e41dafbb86c6eae580f70($context, $indent, $value);
        $buffer .= '</h4>
';
        $buffer .= $indent . '        <p>';
        $value = $context->find('str');
        $buffer .= $this->sectionD07f3c62c698e6fcf13e789fc0913e5a($context, $indent, $value);
        $buffer .= '</p>
';
        $buffer .= $indent . '        <div class="d-flex flex-wrap gap-2">
';
        $buffer .= $indent . '            <a class="btn btn-outline-primary" href="https://eduardokraus.com" target="_blank" rel="noopener noreferrer">
';
        $buffer .= $indent . '                ';
        $value = $context->find('str');
        $buffer .= $this->section941dc602a604887220b88a06e52d63a5($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '            </a>
';
        $buffer .= $indent . '            <a class="btn btn-outline-secondary" href="https://github.com/EduardoKrausME/moodle-local-kopere_dashboard/" 
';
        $buffer .= $indent . '               target="_blank" rel="noopener noreferrer">
';
        $buffer .= $indent . '                ';
        $value = $context->find('str');
        $buffer .= $this->sectionCf372e1f2b063437109fcc2e5c78af44($context, $indent, $value);
        $buffer .= '
';
        $buffer .= $indent . '            </a>
';
        $buffer .= $indent . '        </div>
';
        $buffer .= $indent . '    </div>
';
        $buffer .= $indent . '</div>
';

        return $buffer;
    }

    private function section26c4549180529a99de5f316520f3353d(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'about_description_title, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'about_description_title, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section06518d88532ac6017c0e09a28f2584bf(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'about_description_text, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'about_description_text, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section9cf38b15e21e41dafbb86c6eae580f70(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'about_support_title, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'about_support_title, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionD07f3c62c698e6fcf13e789fc0913e5a(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'about_support_text, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'about_support_text, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function section941dc602a604887220b88a06e52d63a5(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'about_website_label, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'about_website_label, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

    private function sectionCf372e1f2b063437109fcc2e5c78af44(Mustache_Context $context, $indent, $value)
    {
        $buffer = '';
    
        if (!is_string($value) && is_callable($value)) {
            $source = 'about_github_label, local_kopere_dashboard';
            $result = (string) call_user_func($value, $source, $this->lambdaHelper);
            $buffer .= $result;
        } elseif (!empty($value)) {
            $values = $this->isIterable($value) ? $value : array($value);
            foreach ($values as $value) {
                $context->push($value);
                
                $buffer .= 'about_github_label, local_kopere_dashboard';
                $context->pop();
            }
        }
    
        return $buffer;
    }

}
