#!/bin/bash

_RUN=$1

${_RUN} "chown -R 1000:www ./"
${_RUN} "chmod -R 0705 ./storage ./bootstrap/cache"
${_RUN} "rm -Rf ./storage/logs/*"



#PS1="\[\e[1;34m\](\t)\[\e[0m\] \[\e[0;31m\]\u@\h\[\e[0m\] \[\e[1;32m\][\w]\[\e[0m\] \[\e[0;35m\]>\[\e[0m\] "
#
## Colorisation
#export LS_OPTIONS='--color=auto'
#eval "`dircolors`"
#alias ls='ls $LS_OPTIONS'
#alias ll='ls $LS_OPTIONS -l'
#alias l='ls $LS_OPTIONS -lA'
#
## Alias
#alias rm='rm -i'
#alias cp='cp -i'
#alias mv='mv -i'
#alias cd..='cd ..'
#alias ..='cd ..'
#alias cl='clear'
#
## Alias de raccourcis
## Server
#alias server-maj='apt-get -y -qq update && apt-get -y -qq upgrade && apt-get -y -qq autoremove --purge'
#alias server-reboot='/sbin/reboot
